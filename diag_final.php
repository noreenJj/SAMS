<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

echo "=== Profile routes ===\n";
foreach (Route::getRoutes() as $r) {
    if (stripos($r->uri(), 'profile') !== false) {
        echo "  {$r->getName()} => /{$r->uri()}\n";
    }
}

echo "\n=== Sidebar menu logic check ===\n";
$user = \App\Models\User::where('email', 'test.exhibitor@tradefair.local')->first();
echo "  Exhibitor account_type: {$user->account_type}\n";
echo "  sidebarIsAdmin: " . ((int)$user->account_type === 1 ? 'TRUE (BUG!)' : 'FALSE (sahihi)') . "\n";

echo "\n=== ModuleNo distribution by account_type ===\n";
foreach ([1, 2, 3] as $type) {
    $count = DB::table('users')->where('account_type', $type)->count();
    $sample = DB::table('users')->where('account_type', $type)->first();
    if ($sample) {
        echo "  account_type={$type}: {$count} users (sample: {$sample->email})\n";
    }
}

echo "\n=== B2B Gate definitions ===\n";
$gates = DB::table('permissions')->where('name', 'like', '%B2B%')->get();
foreach ($gates as $g) {
    echo "  Permission: {$g->name}\n";
}

echo "\n=== Check routes for My Company / Book Booth ===\n";
foreach (Route::getRoutes() as $r) {
    $uri = strtolower($r->uri());
    $name = strtolower($r->getName() ?? '');
    if (stripos($uri, 'my-compan') !== false || stripos($uri, 'my-compan') !== false 
        || stripos($name, 'my.compan') !== false
        || stripos($uri, 'browse') !== false 
        || stripos($uri, 'book-booth') !== false
        || stripos($name, 'book-booth') !== false) {
        echo "  {$r->getName()} => /{$r->uri()} (middleware: " . implode(', ', $r->middleware()) . ")\n";
    }
}