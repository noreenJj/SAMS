<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$s = config('session');
echo json_encode([
    'driver'     => $s['driver'],
    'lifetime'   => $s['lifetime'],
    'domain'     => $s['domain'],
    'secure'     => $s['secure'],
    'same_site'  => $s['same_site'],
    'path'       => $s['path'],
    'cookie'     => $s['cookie'],
    'encrypt'    => $s['encrypt'],
    'app_url'    => config('app.url'),
    'app_env'    => config('app.env'),
    'app_debug'  => config('app.debug'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);