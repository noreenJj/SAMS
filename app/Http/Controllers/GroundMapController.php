<?php

namespace App\Http\Controllers;

use App\Services\GroundMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Sabasaba ground map: the Next.js app in public/ground-map (source: next/ground-map).
 *
 * Everybody may look, also visitors without a login. Editing needs an admin
 * role and typing a phrase first. Both are checked here on every change, so
 * the buttons in the browser are not what protects the map.
 */
class GroundMapController extends Controller
{
    private const APP_PATH = '/ground-map/index.html';
    private const SESSION_KEY = 'ground_map_edit';

    /**
     * The only varlecon.com admin calls the map editor makes. Adding or deleting
     * a whole venue is left out on purpose.
     */
    private const ALLOWED = [
        ['GET', '#^venues$#'],
        ['GET|POST', '#^venues/\d+/zones$#'],
        ['GET|PUT', '#^venues/\d+/calibration$#'],
        ['POST', '#^venues/[a-z0-9-]+/publish$#'],
        ['PUT|DELETE', '#^zones/\d+$#'],
        ['GET|POST', '#^zones/\d+/(beacons|edges)$#'],
        ['PUT|DELETE', '#^beacons/\d+$#'],
        ['DELETE', '#^edges/\d+$#'],
    ];

    /** GET /live-map[?from=CODE] */
    public function index(Request $request)
    {
        $query = $this->placeForCode($request->query('from'));
        $src = self::APP_PATH . ($query ? '?' . http_build_query($query) : '');

        // Visitors scanning a QR code have no SAMS menu to show: full screen.
        return $request->user() ? view('SAC.map.ground', ['src' => $src]) : redirect($src);
    }

    /** GET /ground-map-api/map */
    public function map(Request $request, GroundMap $maps)
    {
        return response()->json($maps->current() + [
            'can_edit' => $this->mayEdit($request),
            'edit_key_missing' => $this->hasEditRole($request) && blank(config('ground_map.admin_key')),
            'editing_until' => $this->editingUntil($request),
            'edit_phrase' => $this->phrase('edit'),
            'publish_phrase' => $this->phrase('publish'),
            'csrf' => csrf_token(),
        ])->header('Cache-Control', 'no-store');
    }

    /** POST /ground-map-api/unlock {phrase} */
    public function unlock(Request $request)
    {
        abort_unless($this->mayEdit($request), 403);
        if (trim((string) $request->input('phrase')) !== $this->phrase('edit')) {
            return response()->json(['error' => 'Type "' . $this->phrase('edit') . '" exactly as shown.'], 422);
        }
        $this->extend($request);
        $this->audit($request, 'unlocked editing');

        return response()->json(['editing_until' => $this->editingUntil($request)]);
    }

    /** POST /ground-map-api/lock */
    public function lock(Request $request)
    {
        $request->session()->forget(self::SESSION_KEY);

        return response()->json(['editing_until' => null]);
    }

    /** ANY /ground-map-api/admin/{path} : the editor's calls, passed on with the secret key. */
    public function forward(Request $request, GroundMap $maps, string $path)
    {
        abort_unless($this->mayEdit($request), 403);
        if (!$this->editingUntil($request)) {
            return response()->json(['error' => 'Editing is locked. Unlock it again to continue.'], 423);
        }

        $method = $request->method();
        $allowed = collect(self::ALLOWED)->contains(
            fn ($rule) => in_array($method, explode('|', $rule[0]), true) && preg_match($rule[1], $path)
        );
        abort_unless($allowed, 404);

        // Read raw: Laravel's input cleaning would turn an empty beacon label into null.
        $body = json_decode($request->getContent()) ?: new \stdClass();
        $publishing = preg_match('#/publish$#', $path);
        if ($publishing) {
            abort_unless($path === 'venues/' . config('ground_map.venue') . '/publish', 404);
            if (trim((string) ($body->confirm ?? '')) !== $this->phrase('publish')) {
                return response()->json(['error' => 'Type "' . $this->phrase('publish') . '" to publish.'], 422);
            }
            unset($body->confirm);
        }

        try {
            $http = Http::withHeaders(['X-Api-Key' => config('ground_map.admin_key')])
                ->withOptions(['connect_timeout' => 5])->timeout(25);
            if (in_array($method, ['POST', 'PUT'], true)) {
                $http->withBody(json_encode($body, JSON_UNESCAPED_UNICODE), 'application/json');
            }
            $response = $http->send($method, $this->adminUrl($path));
        } catch (\Throwable $e) {
            Log::warning('Ground map edit failed: ' . $e->getMessage());

            return response()->json(['error' => 'varlecon.com did not answer. The change may not be saved.'], 502);
        }

        if ($response->status() === 401) {
            return response()->json(['error' => 'varlecon.com refused the key in VARLECON_ADMIN_KEY.'], 502);
        }
        if ($method !== 'GET' && $response->successful()) {
            $this->extend($request);
            $this->audit($request, $method . ' ' . $path, $publishing ? [] : (array) $body);
            if ($publishing) {
                $maps->sync();
            }
        }

        return response($response->body(), $response->status())->header('Content-Type', 'application/json');
    }

    private function adminUrl(string $path): string
    {
        return config('ground_map.api_url') . '/admin/' . $path;
    }

    private function phrase(string $action): string
    {
        return $action . ' ' . config('ground_map.venue');
    }

    private function mayEdit(Request $request): bool
    {
        return $this->hasEditRole($request) && filled(config('ground_map.admin_key'));
    }

    private function hasEditRole(Request $request): bool
    {
        return $request->user() && in_array((int) $request->user()->role, config('ground_map.edit_roles'), true);
    }

    private function extend(Request $request): void
    {
        $request->session()->put(self::SESSION_KEY, [
            'user' => $request->user()->getAuthIdentifier(),
            'until' => now()->addMinutes(config('ground_map.edit_minutes'))->timestamp,
        ]);
    }

    private function editingUntil(Request $request): ?string
    {
        $lock = $request->session()->get(self::SESSION_KEY);
        $valid = $lock && $this->mayEdit($request)
            && $lock['user'] === $request->user()->getAuthIdentifier()
            && $lock['until'] > now()->timestamp;

        return $valid ? date(DATE_ATOM, $lock['until']) : null;
    }

    /** Who changed what: storage/logs/ground-map.log */
    private function audit(Request $request, string $action, array $body = []): void
    {
        Log::channel('ground_map')->info($action, [
            'user' => $request->user()->getAuthIdentifier(),
            'email' => $request->user()->email,
            'ip' => $request->ip(),
            'data' => $body,
        ]);
    }

    /**
     * A printed QR code holds a waypoint's code. Open the map at its pin (set in
     * /admin/live-map), or without a pin at the place with the same name.
     */
    private function placeForCode($code): array
    {
        if (!is_string($code) || $code === '' || !Schema::hasTable('map_waypoints')) {
            return [];
        }
        $w = DB::table('map_waypoints')->where('code', $code)->first();
        $placed = isset($w->ground_x, $w->ground_y);

        return array_filter([
            'place' => $w->name ?? null,
            'at' => $placed ? (float) $w->ground_x . ',' . (float) $w->ground_y : null,
        ]);
    }
}
