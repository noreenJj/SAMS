<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use App\Models\User;

$user = User::where('email', 'test.exhibitor@tradefair.local')->first();
$uuid = $user->user_uuid;

echo "=== Exhibitor UUID ===\n";
echo "  {$uuid}\n\n";

echo "=== company_admins mapping ===\n";
$ca = DB::table('company_admins')->where('adminId', $uuid)->first();
echo "  " . ($ca ? json_encode($ca) : "HAKIPO!") . "\n\n";

if ($ca) {
    echo "=== Company query (kama controller) ===\n";
    $company = DB::table('company_admins')
        ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
        ->where('company_admins.adminId', $uuid)
        ->select('companies.*')
        ->first();
    echo "  " . ($company ? "FOUND: {$company->companyName}" : "NULL — JOIN INASHINDWA!") . "\n\n";
}

echo "=== Exhibitor permissions ===\n";
$permissions = $user->getAllPermissions()->pluck('name')->toArray();
echo "  Count: " . count($permissions) . "\n";
if (count($permissions) > 0) {
    foreach (array_slice($permissions, 0, 15) as $p) {
        echo "  - {$p}\n";
    }
} else {
    echo "  (HAKUNA — hii ndio sababu ya 401!)\n";
}

echo "\n=== Permissions zinazohitajika (kwenye DB) ===\n";
$needed = DB::table('permissions')
    ->whereIn('name', ['Book Space', 'View My Profile', 'Manage Profile', 'View Company', 'View My Invoice'])
    ->get();
foreach ($needed as $p) {
    echo "  - {$p->name} (id={$p->id})\n";
}

echo "\n=== My Company route ===\n";
foreach (\Illuminate\Support\Facades\Route::getRoutes() as $r) {
    if (stripos($r->uri(), 'mycompan') !== false || stripos($r->uri(), 'my-compan') !== false) {
        echo "  {$r->getName()} => /{$r->uri()}\n";
        echo "  Middleware: " . implode(', ', $r->middleware()) . "\n\n";
    }
}

echo "=== Profile routes ===\n";
foreach (\Illuminate\Support\Facades\Route::getRoutes() as $r) {
    if ($r->getName() === 'profiles.index' || stripos($r->uri(), 'profiles') !== false) {
        if (stripos($r->uri(), 'profile') !== false && !stripos($r->uri(), 'company')) {
            echo "  {$r->getName()} => /{$r->uri()}\n";
        }
    }
}