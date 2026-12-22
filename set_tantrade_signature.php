<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\SAC\ContractVersion;

$contract = ContractVersion::first();

if (!$contract) {
    echo "No contract found\n";
    exit(1);
}

// Signature ya Mratibu (base64 - weka saini halisi)
// Kwa sasa, tunaweka placeholder (pixel 1x1)
$signatureBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

if (preg_match('/^data:image\/(\w+);base64,/', $signatureBase64, $matches)) {
    $imageType = $matches[1];
    $imageData = substr($signatureBase64, strpos($signatureBase64, ',') + 1);
    $imageData = base64_decode($imageData);
    
    $filename = 'signatures/tantrade_' . $contract->version_id . '_' . time() . '.' . $imageType;
    \Storage::disk('public')->put($filename, $imageData);
    
    $contract->update([
        'tantrade_signer_name' => 'John Doe',
        'tantrade_signer_position' => 'Director General',
        'tantrade_signature_path' => $filename,
        'tantrade_signed_at' => now(),
    ]);
    
    echo "✅ Signature ya Mratibu imewekwa: " . $filename . "\n";
    echo "   Signer: John Doe\n";
    echo "   Position: Director General\n";
} else {
    echo "❌ Invalid signature format\n";
}