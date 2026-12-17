<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$email = $argv[1] ?? null;
if (!$email) {
    echo "Usage: php whoami.php <email>\n";
    exit(1);
}

$user = User::where('email', $email)->first();
if (!$user) {
    echo "User haipo: $email\n";
    exit(1);
}

echo str_repeat('=', 70) . "\n";
echo "USER: {$user->email}\n";
echo str_repeat('=', 70) . "\n";
echo "ID:              {$user->id}\n";
echo "Name:            {$user->first_name} {$user->last_name}\n";
echo "account_type:    {$user->account_type}  (1=staff, 2=external)\n";
echo "account_status:  {$user->account_status}\n";
echo "user_status:     {$user->user_status}\n";
echo "legacy role:     {$user->role}\n";
echo "\nSPATIE ROLES:\n";
foreach ($user->getRoleNames() as $r) {
    $role = \Spatie\Permission\Models\Role::where('name', $r)->first();
    echo "  - {$r} (" . $role->permissions()->count() . " permissions)\n";
}
echo "\nPERMISSIONS (total: " . $user->getAllPermissions()->count() . "):\n";
$perms = $user->getAllPermissions()->pluck('name')->sort();
foreach ($perms as $p) {
    echo "  - {$p}\n";
}
echo "\n";