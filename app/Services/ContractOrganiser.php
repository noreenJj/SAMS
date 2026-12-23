<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * The Director General on page 5 of a DITF contract.
 *
 * The date that counts is the contract's first signature, exhibitor or witness.
 *
 * - Signed before config('contract.organiser_from'): null, meaning
 *   the original scanned page (Dr. Latifa Mohamed Khamis).
 * - Signed on or after it: the DG copied from board_signing at that
 *   moment (table contract_organisers). Copied on first use if board_signing
 *   was down when they signed.
 * - Not signed yet: today's DG from board_signing (cached for 10 minutes).
 */
class ContractOrganiser
{
    private const DISK = 'local';
    private const DIR = 'contract-organiser';

    /** @return array{name:string,title:string,signature_path:?string}|null */
    public function forContract(string $registrationID, ?string $eventId, $firstSignedAt): ?array
    {
        $from = config('contract.organiser_from');
        $day = $firstSignedAt ? Carbon::parse($firstSignedAt) : now();
        if (empty($from) || Carbon::parse($from)->startOfDay()->gt($day)) {
            return null;
        }

        if ($firstSignedAt) {
            $saved = DB::table('contract_organisers')->where('registration_id', $registrationID)->where('event_id', $eventId)->first();
            if (!$saved) {
                $saved = $this->snapshot($registrationID, $eventId);
            }
            if ($saved) {
                return ['name' => $saved->full_name, 'title' => $saved->position_title ?? '', 'signature_path' => $saved->signature_path];
            }
        }

        $current = $this->current();

        // board_signing unreachable: page 5 still uses the new layout, with the DG lines blank.
        return $current ?? ['name' => '', 'title' => '', 'signature_path' => null];
    }

    /** Copy today's DG onto this contract. Called at the first signature. */
    public function snapshot(string $registrationID, ?string $eventId)
    {
        $current = $this->current();
        if (!$current) {
            return null;
        }
        DB::table('contract_organisers')->insertOrIgnore([
            'registration_id' => $registrationID,
            'event_id' => $eventId,
            'full_name' => $current['name'],
            'position_title' => $current['title'],
            'board_signing_signature_id' => $current['signature_id'],
            'signature_path' => $current['signature_path'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('contract_organisers')->where('registration_id', $registrationID)->where('event_id', $eventId)->first();
    }

    public function signatureFile(?string $path): ?string
    {
        if (!$path || str_contains($path, '..') || !Storage::disk(self::DISK)->exists($path)) {
            return null;
        }

        return Storage::disk(self::DISK)->path($path);
    }

    /** Today's DG from board_signing, or null if it cannot be reached. */
    private function current(): ?array
    {
        $cfg = config('contract.board_signing');
        if (empty($cfg['url']) || empty($cfg['token'])) {
            return null;
        }

        return Cache::remember('contract-organiser:current', 600, function () use ($cfg) {
            try {
                $res = Http::withToken($cfg['token'])->acceptJson()->timeout($cfg['timeout'])
                    ->get($cfg['url'] . '/api/v1/integrations/organiser-signature');
                if (!$res->successful()) {
                    Log::warning('board_signing organiser lookup failed', ['status' => $res->status(), 'message' => $res->json('message')]);

                    return null;
                }
                $png = base64_decode((string) $res->json('signature_png_base64'), true);
                $sigId = preg_replace('/[^A-Za-z0-9-]/', '', (string) $res->json('signature_id'));
                if (!$png || substr($png, 0, 8) !== "\x89PNG\r\n\x1a\n" || $sigId === '') {
                    Log::warning('board_signing returned an unusable organiser signature');

                    return null;
                }
                $path = self::DIR . '/' . $sigId . '.png';
                if (!Storage::disk(self::DISK)->exists($path)) {
                    Storage::disk(self::DISK)->put($path, $png);
                }

                return [
                    'name' => (string) $res->json('full_name'),
                    'title' => (string) config('contract.organiser_title', 'Director General'),
                    'signature_id' => $sigId,
                    'signature_path' => $path,
                ];
            } catch (\Throwable $e) {
                Log::warning('board_signing unreachable', ['error' => $e->getMessage()]);

                return null;
            }
        });
    }
}
