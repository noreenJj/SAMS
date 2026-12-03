<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

$email = 'test.superadmin@tradefair.local';
$password = 'Password@123';

echo "=== LOGIN DIAGNOSTIC ===\n\n";

// 1. User ipo?
$user = User::where('email', $email)->first();
echo "1. User exists: " . ($user ? "YES (id={$user->id})" : "NO") . "\n";
if (!$user) exit;

// 2. Hash check
$check = Hash::check($password, $user->password);
echo "2. Hash::check: " . ($check ? "PASS" : "FAIL <-- PROBLEM") . "\n";
echo "   Stored hash (first 30): " . substr($user->password, 0, 30) . "...\n";
echo "   Stored hash length: " . strlen($user->password) . " chars\n";

// 3. Account state
echo "3. User state:\n";
echo "   account_status: " . var_export($user->account_status, true) . "\n";
echo "   user_status: " . var_export($user->user_status, true) . "\n";
echo "   email_verified_at: " . var_export($user->email_verified_at, true) . "\n";
echo "   isAcceptedTerms: " . var_export($user->isAcceptedTerms, true) . "\n";

// 4. Default guard
echo "4. Auth config:\n";
echo "   default guard: " . config('auth.defaults.guard') . "\n";
echo "   default provider: " . config('auth.defaults.provider') . "\n";
echo "   provider model: " . config('auth.providers.' . config('auth.defaults.provider') . '.model') . "\n";

// 5. Auth::attempt
echo "5. Auth::attempt: ";
$attempt = Auth::attempt(['email' => $email, 'password' => $password]);
echo ($attempt ? "PASS" : "FAIL <-- PROBLEM") . "\n";
if ($attempt) {
    echo "   Auth::user: " . Auth::user()->email . "\n";
    Auth::logout();
}

// 6. Controller - custom?
$rc = new ReflectionClass('App\Http\Controllers\Auth\AuthenticatedSessionController');
$file = $rc->getFileName();
echo "6. Login controller: {$file}\n";
echo "   Size: " . filesize($file) . " bytes\n";
echo "   Lines: " . count(file($file)) . "\n";

$methods = $rc->getMethods();
foreach ($methods as $m) {
    if ($m->class === $rc->getName()) {
        echo "   method: " . $m->getName() . " (lines " . $m->getStartLine() . "-" . $m->getEndLine() . ")\n";
    }
}

// 7. RouteServiceProvider::HOME
$rsp = new ReflectionClass('App\Providers\RouteServiceProvider');
if ($rsp->hasConstant('HOME')) {
    echo "7. RouteServiceProvider::HOME = " . \App\Providers\RouteServiceProvider::HOME . "\n";
} else {
    echo "7. RouteServiceProvider::HOME = NOT DEFINED\n";
}

// 8. LoginRequest - custom?
$lr = new ReflectionClass('App\Http\Requests\Auth\LoginRequest');
$lrfile = $lr->getFileName();
echo "8. LoginRequest: {$lrfile} (" . filesize($lrfile) . " bytes)\n";

echo "\n=== END ===\n";