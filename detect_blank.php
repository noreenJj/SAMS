<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

$email = $argv[1] ?? 'test.admin@tradefair.local';
$baseUrl = 'http://tradefair.local';

$user = User::where('email', $email)->first();
if (!$user) { echo "User haipo\n"; exit(1); }

$levelOne = DB::table('level_one_menuses')->where('level_one_menu_status', 1)->where('moduleNo', 1)->get();
$levelTwo = DB::table('level_two_menuses')->where('level_two_menu_status', 1)->get();

$allMenus = [];
foreach ($levelTwo as $lt) {
    $parent = $levelOne->firstWhere('level_one_menu_id', $lt->upper_level_id);
    if (!$parent) continue;
    $parentGate = $parent->level_one_gate_name;
    if (!empty($parentGate) && $parentGate !== '#') {
        try { if (!$user->can($parentGate)) continue; } catch (\Throwable $e) { continue; }
    }
    $menuGate = $lt->level_two_gate_name;
    if (!empty($menuGate) && $menuGate !== '#') {
        try { if (!$user->can($menuGate)) continue; } catch (\Throwable $e) { continue; }
    }
    $allMenus[] = [
        'group' => $parent->level_one_common_name,
        'name' => $lt->level_two_common_name,
        'link' => $lt->level_two_menu_link,
    ];
}

function menu_link_url(?string $link): string {
    if (empty($link) || $link === '#') return '#';
    if (preg_match('#^https?://#i', $link)) return $link;
    try { if (Route::has($link)) return route($link); } catch (\Throwable $e) {}
    return url(ltrim($link, '/'));
}

// Login
$jar = sys_get_temp_dir() . '/cookies_' . uniqid() . '.txt';
$html = shell_exec('curl -s -c ' . escapeshellarg($jar) . ' ' . escapeshellarg($baseUrl . '/login'));
preg_match('/name="_token"\s+value="([^"]+)"/', $html ?? '', $m);
$token = $m[1] ?? null;
if (!$token) { echo "CSRF fail\n"; exit(1); }

shell_exec('curl -s -o NUL -b ' . escapeshellarg($jar) . ' -c ' . escapeshellarg($jar) . 
    ' ' . escapeshellarg($baseUrl . '/login') .
    ' --data-urlencode "_token=' . $token . '"' .
    ' --data-urlencode "user_name=' . $email . '"' .
    ' --data-urlencode "password=Password@123"');

echo "=== BLANK PAGE DETECTOR: {$email} ===\n\n";
echo str_repeat('=', 130) . "\n";
printf("%-8s %-12s %-28s %-38s %s\n", 'STATUS', 'LENGTH', 'GROUP', 'MENU', 'URL');
echo str_repeat('-', 130) . "\n";

$blank = [];
$total = 0;

foreach ($allMenus as $menu) {
    $url = menu_link_url($menu['link']);
    if ($url === '#') continue;
    $total++;
    
    $tmp = sys_get_temp_dir() . '/body_' . uniqid() . '.html';
    $status = trim(shell_exec(
        'curl -s -o ' . escapeshellarg($tmp) . ' -w "%{http_code}" -b ' . escapeshellarg($jar) . ' ' . escapeshellarg($url)
    ));
    $length = file_exists($tmp) ? filesize($tmp) : 0;
    
    // Blank = 200 but content < 8000 bytes (typically blank layout)
    $isBlank = ($status === '200' && $length < 8000);
    
    $badge = $status;
    if ($isBlank) {
        $blank[] = ['group' => $menu['group'], 'name' => $menu['name'], 'url' => $url, 'len' => $length];
        $badge = '200 BLANK';
    }
    
    printf("%-8s %-12d %-28s %-38s %s\n",
        $badge,
        $length,
        mb_substr($menu['group'], 0, 26),
        mb_substr($menu['name'], 0, 36),
        $url
    );
    
    @unlink($tmp);
}

@unlink($jar);

echo str_repeat('=', 130) . "\n\n";
echo "=== SUMMARY ===\n";
echo "  Total menus: {$total}\n";
echo "  Blank pages: " . count($blank) . "\n\n";

if (!empty($blank)) {
    echo "=== BLANK PAGES (need investigation) ===\n";
    foreach ($blank as $b) {
        echo "  [{$b['len']} bytes] {$b['group']} → {$b['name']}\n";
        echo "      URL: {$b['url']}\n";
    }
}