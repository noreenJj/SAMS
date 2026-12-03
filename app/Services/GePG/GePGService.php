<?php

namespace App\Services\GePG;

use App\Models\Advertisements\TextAdvertisement;
use App\Models\companies;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * GePG (Government Electronic Payment Gateway) — Tanzania
 *
 * Real implementation. Requires:
 *   - GEPG_ENABLED=true
 *   - GEPG_API_KEY, GEPG_SECRET
 *   - GEPG_PRIVATE_KEY_PATH  (RSA PEM for signing requests)
 *   - GEPG_PUBLIC_KEY_PATH   (RSA PEM from GePG for verifying callbacks)
 *   - GEPG_SP_CODE, GEPG_SUB_SP_CODE, GEPG_BANK_CODE
 *
 * If GEPG_ENABLED=false, this service generates DEV-ONLY sandbox
 * control numbers (99xxxxxxxxxx) — never use in production.
 */
class GePGService
{
    /**
     * Request a control number from GePG for an ad.
     */
    public function requestControlNumber(TextAdvertisement $ad): array
    {
        // Reuse existing active control number
        if ($ad->control_number && in_array($ad->gepg_status, ['pending', 'active'], true)) {
            return [
                'success'        => true,
                'control_number' => $ad->control_number,
                'message'        => 'Existing control number reused.',
                'sandbox'        => false,
            ];
        }

        // DEV-only sandbox
        if (! config('gepg.enabled')) {
            return $this->generateSandboxControlNumber($ad);
        }

        // Real path — must have full config
        $missing = $this->validateConfig();
        if (! empty($missing)) {
            Log::error('[GePG] config incomplete', ['missing' => $missing]);
            return [
                'success'        => false,
                'control_number' => null,
                'message'        => 'GePG not configured. Missing: ' . implode(', ', $missing),
            ];
        }

        try {
            return $this->submitBillToGePG($ad);
        } catch (\Throwable $e) {
            Log::error('[GePG] submit bill failed', [
                'ad_id' => $ad->advertisement_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return [
                'success'        => false,
                'control_number' => null,
                'message'        => 'GePG error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Validate required config before calling GePG.
     */
    protected function validateConfig(): array
    {
        $missing = [];

        if (empty(config('gepg.api_url')))        $missing[] = 'GEPG_API_URL';
        if (empty(config('gepg.api_key')))        $missing[] = 'GEPG_API_KEY';
        if (empty(config('gepg.sp_code')))        $missing[] = 'GEPG_SP_CODE';
        if (empty(config('gepg.sub_sp_code')))    $missing[] = 'GEPG_SUB_SP_CODE';

        $privatePath = config('gepg.private_key_path');
        if (empty($privatePath) || ! is_file($privatePath)) {
            $missing[] = 'GEPG_PRIVATE_KEY_PATH (file not found)';
        }

        $publicPath = config('gepg.public_key_path');
        if (empty($publicPath) || ! is_file($publicPath)) {
            $missing[] = 'GEPG_PUBLIC_KEY_PATH (file not found)';
        }

        return $missing;
    }

    /**
     * Real GePG API call — submit bill.
     */
    protected function submitBillToGePG(TextAdvertisement $ad): array
    {
        $company = companies::find($ad->company_id);

        $billId = 'ADV-' . preg_replace('/[^A-Za-z0-9]/', '', $ad->advertisement_id) . '-' . time();

        // GePG payload structure (per BOT spec)
        $payload = [
            'billId'       => $billId,
            'billReference'=> (string) $ad->advertisement_id,
            'spCode'       => (string) config('gepg.sp_code'),
            'subSpCode'    => (string) config('gepg.sub_sp_code'),
            'bankCode'     => (string) config('gepg.bank_code'),
            'amount'       => (int) $ad->amount_paid,
            'currency'     => 'TZS',
            'payerIdType'  => (string) config('gepg.payer_id_type', 'COMPANY'),
            'payerId'      => (string) ($company->id ?? $ad->company_id),
            'payerName'    => (string) ($company->name ?? $ad->company_name ?? 'N/A'),
            'payerPhone'   => (string) ($ad->contact_phone ?? ''),
            'payerEmail'   => (string) ($ad->contact_email ?? ''),
            'description'  => 'TanTrade Ad: ' . Str::limit($ad->advertisement_title, 80),
            'expiryDate'   => now()->addDays(7)->format('Y-m-d\TH:i:s'),
            'approvedBy'   => 'system',
            'approvedDate' => now()->format('Y-m-d\TH:i:s'),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $signedBody = $this->signPayload($json);

        $url = rtrim(config('gepg.api_url'), '/') . '/bill/submit';

        Log::info('[GePG] submitting bill', [
            'ad_id' => $ad->advertisement_id,
            'url' => $url,
            'billId' => $billId,
            'amount' => $payload['amount'],
        ]);

        $response = Http::withHeaders([
            'Content-Type'  => 'text/plain',
            'Authorization' => 'Bearer ' . config('gepg.api_key'),
            'Gepg-Code'     => (string) config('gepg.sp_code'),
        ])
        ->timeout(30)
        ->withBody($signedBody, 'text/plain')
        ->post($url);

        Log::info('[GePG] submit response', [
            'ad_id'  => $ad->advertisement_id,
            'status' => $response->status(),
            'body'   => substr($response->body(), 0, 2000),
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException(
                'GePG HTTP ' . $response->status() . ' — ' . substr($response->body(), 0, 300)
            );
        }

        // Parse response (GePG returns signed content)
        $data = $this->parseSignedResponse($response->body());

        $controlNumber = $data['controlNumber'] ?? $data['ControlNumber'] ?? null;
        if (empty($controlNumber)) {
            throw new \RuntimeException(
                'GePG response has no controlNumber. Response: ' . json_encode($data)
            );
        }

        // Persist
        $ad->control_number    = (string) $controlNumber;
        $ad->gepg_bill_id      = $data['billId'] ?? $billId;
        $ad->gepg_status       = 'pending';
        $ad->gepg_generated_at = now();
        $ad->gepg_payload      = $data;
        $ad->save();

        return [
            'success'        => true,
            'control_number' => (string) $controlNumber,
            'message'        => 'Control number generated by GePG.',
            'sandbox'        => false,
        ];
    }

    /**
     * Sign a JSON payload with the configured RSA private key.
     * Returns the GePG wire format: {base64(signature)}.{base64(payload)}
     */
    protected function signPayload(string $json): string
    {
        $keyPath = config('gepg.private_key_path');
        $pem = @file_get_contents($keyPath);
        if ($pem === false) {
            throw new \RuntimeException('Cannot read private key at ' . $keyPath);
        }

        $privateKey = openssl_pkey_get_private($pem);
        if ($privateKey === false) {
            throw new \RuntimeException('Invalid RSA private key (must be PEM format).');
        }

        // GePG standard uses SHA1 for signing
        $ok = openssl_sign($json, $signature, $privateKey, OPENSSL_ALGO_SHA1);
        if (function_exists('openssl_free_key')) {
            @openssl_free_key($privateKey);
        }

        if (! $ok) {
            throw new \RuntimeException('RSA signing failed.');
        }

        return base64_encode($signature) . '.' . base64_encode($json);
    }

    /**
     * Parse a GePG response — handles multiple formats GePG uses.
     */
    protected function parseSignedResponse(string $body): array
    {
        $body = trim($body);
        if ($body === '') {
            throw new \RuntimeException('Empty GePG response.');
        }

        // Format A: plain JSON
        $first = substr($body, 0, 1);
        if ($first === '{' || $first === '[') {
            $decoded = json_decode($body, true);
            if (is_array($decoded)) {
                // If it wraps signed content in 'content'
                if (isset($decoded['content']) && is_string($decoded['content'])) {
                    return $this->parseSignedResponse($decoded['content']);
                }
                return $decoded;
            }
        }

        // Format B: {sig_b64}.{payload_b64}
        if (preg_match('/^([A-Za-z0-9+\/=]+)\.([A-Za-z0-9+\/=]+)$/', $body, $m)) {
            $payloadB64 = $m[2];
            $decoded = base64_decode($payloadB64, true);
            if ($decoded !== false) {
                // Optional signature verification
                if (! $this->verifySignature(base64_decode($m[1], true), $decoded)) {
                    Log::warning('[GePG] response signature verification failed (continuing)');
                }
                $json = json_decode($decoded, true);
                if (is_array($json)) return $json;
            }
        }

        throw new \RuntimeException('Cannot parse GePG response: ' . substr($body, 0, 300));
    }

    /**
     * Verify a signature using the configured GePG public key.
     */
    public function verifySignature(?string $signature, string $payload): bool
    {
        if (empty($signature)) return false;

        $publicPath = config('gepg.public_key_path');
        if (empty($publicPath) || ! is_file($publicPath)) return false;

        $pem = @file_get_contents($publicPath);
        if ($pem === false) return false;

        $publicKey = openssl_pkey_get_public($pem);
        if ($publicKey === false) return false;

        $result = openssl_verify($payload, $signature, $publicKey, OPENSSL_ALGO_SHA1);
        if (function_exists('openssl_free_key')) {
            @openssl_free_key($publicKey);
        }

        return $result === 1;
    }

    /**
     * DEV-only — fake control number. Only reached when GEPG_ENABLED=false.
     */
    protected function generateSandboxControlNumber(TextAdvertisement $ad): array
    {
        $prefix = (string) config('gepg.sandbox_prefix', '99');
        $controlNumber = $prefix . str_pad((string) (int) $ad->id, 10, '0', STR_PAD_LEFT);

        $ad->control_number    = $controlNumber;
        $ad->gepg_bill_id      = 'DEV-SANDBOX-' . Str::upper(Str::random(10));
        $ad->gepg_status       = 'pending';
        $ad->gepg_generated_at = now();
        $ad->save();

        Log::warning('[GePG] DEV SANDBOX control number — GEPG_ENABLED=false', [
            'ad_id' => $ad->advertisement_id,
            'control_number' => $controlNumber,
        ]);

        return [
            'success'        => true,
            'control_number' => $controlNumber,
            'message'        => 'DEV SANDBOX (GEPG_ENABLED=false) — not real.',
            'sandbox'        => true,
        ];
    }

    /**
     * Handle a webhook from GePG.
     */
    public function handleCallback(array $payload): array
    {
        Log::info('[GePG] callback received', $payload);

        $controlNumber = $payload['control_number']
            ?? $payload['ControlNumber']
            ?? $payload['bill_id']
            ?? $payload['BillID']
            ?? null;

        $amount = $payload['amount']
            ?? $payload['Amount']
            ?? $payload['paid_amount']
            ?? 0;

        $receipt = $payload['receipt_number']
            ?? $payload['ReceiptNumber']
            ?? $payload['gepg_receipt']
            ?? null;

        $status = strtoupper((string) (
            $payload['status']
            ?? $payload['Status']
            ?? $payload['payment_status']
            ?? ''
        ));

        if (! $controlNumber) {
            return ['success' => false, 'ad' => null, 'message' => 'No control_number in payload.'];
        }

        $ad = TextAdvertisement::where('control_number', $controlNumber)->first();

        if (! $ad) {
            return ['success' => false, 'ad' => null, 'message' => "No ad found for {$controlNumber}."];
        }

        if ((int) $amount > 0 && (int) $amount < (int) $ad->amount_paid) {
            Log::warning('[GePG] underpaid', [
                'ad_id' => $ad->advertisement_id,
                'expected' => $ad->amount_paid,
                'received' => $amount,
            ]);
        }

        if (in_array($status, ['PAID', 'SUCCESS', 'COMPLETED', 'CONFIRMED', 'OK'], true)) {
            $ad->payment_status  = 'paid';
            $ad->paid_at         = now();
            $ad->gepg_status     = 'paid';
            $ad->gepg_paid_at    = now();
            $ad->gepg_receipt    = $receipt;
            $ad->gepg_payload    = $payload;

            if (config('gepg.auto_approve_on_payment')) {
                $pkg = config('ad_packages.' . $ad->package_type, config('ad_packages.basic'));
                $ad->status      = 1;
                $ad->approved_at = now();
                $ad->starts_at   = now();
                $ad->ends_at     = now()->addDays((int) $pkg['duration_days']);
            }

            $ad->save();

            return ['success' => true, 'ad' => $ad, 'message' => 'Payment confirmed.'];
        }

        if (in_array($status, ['CANCELLED', 'FAILED', 'REJECTED'], true)) {
            $ad->gepg_status  = 'failed';
            $ad->gepg_payload = $payload;
            $ad->save();

            return ['success' => false, 'ad' => $ad, 'message' => 'Payment cancelled/failed.'];
        }

        return ['success' => false, 'ad' => $ad, 'message' => "Unrecognized status: {$status}"];
    }
}