<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Services\NavigationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LiveNavigationController extends Controller
{
    public function __construct(private NavigationService $nav) {}

    /**
     * Main live map view.
     * Query: ?from=GATE-01 (QR scan)
     */
    public function index(Request $request)
    {
        $fromCode = $request->query('from');
        $fromWaypoint = $fromCode
            ? DB::table('map_waypoints')->where('code', $fromCode)->first()
            : null;

        $mapImage = file_exists(public_path('images/DITFMAP.png'))
            ? asset('images/DITFMAP.png')
            : null;

        return view('SAC.map.live', [
            'fromWaypoint' => $fromWaypoint,
            'mapImage' => $mapImage,
        ]);
    }

    /**
     * JSON: all waypoints + routes + live stats.
     */
    public function data()
    {
        $waypoints = DB::table('map_waypoints')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($w) => [
                'id' => $w->id,
                'code' => $w->code,
                'name' => $w->name,
                'type' => $w->type,
                'description' => $w->description,
                'map_x' => (float) $w->map_x,
                'map_y' => (float) $w->map_y,
                // place on the new ground map, null until somebody puts the pin there
                'ground_x' => isset($w->ground_x) ? (float) $w->ground_x : null,
                'ground_y' => isset($w->ground_y) ? (float) $w->ground_y : null,
                'latitude' => (float) $w->latitude,
                'longitude' => (float) $w->longitude,
            ]);

        $routes = DB::table('map_routes')->get()->map(fn($r) => [
            'from' => $r->from_waypoint_id,
            'to' => $r->to_waypoint_id,
            'distance' => (float) $r->distance_meters,
            'time' => (int) $r->walk_time_seconds,
        ]);

        // Live stats
        $boothsTotal = DB::table('booths')->count();
        $boothsAvailable = DB::table('booths')
            ->whereIn('bookingStatus', ['UNRESERVED', 'AVAILABLE', 'available'])
            ->count();
        $boothsOccupied = $boothsTotal - $boothsAvailable;

        return response()->json([
            'waypoints' => $waypoints,
            'routes' => $routes,
            'stats' => [
                'booths_total' => $boothsTotal,
                'booths_available' => $boothsAvailable,
                'booths_occupied' => $boothsOccupied,
                'timestamp' => now()->toIso8601String(),
                'server_time' => now()->format('H:i:s'),
            ],
        ]);
    }

    /**
     * JSON: shortest path between two points.
     * Query: ?from=CODE_OR_ID&to=CODE_OR_ID
     */
    public function route(Request $request)
    {
        $fromQuery = $request->query('from');
        $toQuery = $request->query('to');

        if (!$fromQuery || !$toQuery) {
            return response()->json(['success' => false, 'message' => 'from na to zinahitajika'], 422);
        }

        // Resolve from
        $fromId = is_numeric($fromQuery) ? (int) $fromQuery : $this->nav->resolveDestination($fromQuery);
        $toId = is_numeric($toQuery) ? (int) $toQuery : $this->nav->resolveDestination($toQuery);

        if (!$fromId || !$toId) {
            return response()->json(['success' => false, 'message' => 'Mahali haijulikani'], 404);
        }

        $result = $this->nav->findShortestPath($fromId, $toId);
        return response()->json($result);
    }

    /**
     * Search waypoints + booths.
     * Query: ?q=TANESCO
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $waypoints = DB::table('map_waypoints')
            ->where('is_active', 1)
            ->where(function ($w) use ($q) {
                $w->where('code', 'LIKE', "%{$q}%")
                  ->orWhere('name', 'LIKE', "%{$q}%");
            })
            ->limit(5)
            ->get()
            ->map(fn($w) => [
                'type' => 'waypoint',
                'id' => $w->id,
                'code' => $w->code,
                'name' => $w->name,
                'label' => "[{$w->type}] {$w->code} Ã¢â‚¬â€ {$w->name}",
            ]);

        $booths = DB::table('booths')
            ->where('boothNo', 'LIKE', "%{$q}%")
            ->whereNotNull('nearest_waypoint_id')
            ->limit(5)
            ->get()
            ->map(fn($b) => [
                'type' => 'booth',
                'boothNo' => $b->boothNo,
                'nearest_waypoint_id' => $b->nearest_waypoint_id,
                'label' => "Booth {$b->boothNo}",
            ]);

        return response()->json([
            'results' => $waypoints->concat($booths)->values(),
        ]);
    }

    /**
     * Download QR code for a waypoint.
     */
    public function qr($code)
    {
        $wp = DB::table('map_waypoints')->where('code', $code)->first();
        if (!$wp) abort(404);

        $url = url('/live-map?from=' . $wp->code);
        $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(600)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($url);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="QR-' . $wp->code . '.svg"',
        ]);
    }

    // ============================================================
    // ADMIN METHODS
    // ============================================================

    private function requireAdmin()
    {
        $u = \Illuminate\Support\Facades\Auth::user();
        if (!$u || (int) $u->account_type !== 1) {
            abort(403, 'Admin only');
        }
    }

    public function adminIndex()
    {
        $this->requireAdmin();

        return view('SAC.map.admin');
    }

    /** Where a pin is on the new ground map (its own coordinates, not the old picture's percentages). */
    private const GROUND_RULE = 'numeric|between:-5000,10000';

    public function adminUpdatePosition(Request $request, $id)
    {
        $this->requireAdmin();
        $position = $request->validate([
            'ground_x' => 'required|' . self::GROUND_RULE,
            'ground_y' => 'required|' . self::GROUND_RULE,
        ]);
        $found = DB::table('map_waypoints')->where('id', $id)->update($position + ['updated_at' => now()]);

        return response()->json(['success' => (bool) $found], $found ? 200 : 404);
    }

    public function adminStore(Request $request)
    {
        $this->requireAdmin();
        $request->validate([
            'code' => 'required|string|max:50|unique:map_waypoints,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:gate,junction,hall,landmark,facility',
            'description' => 'nullable|string',
        ]);
        $id = DB::table('map_waypoints')->insertGetId([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'map_x' => 50, // the old picture is no longer shown
            'map_y' => 50,
            'is_active' => 1,
            'sort_order' => 999,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'id' => $id]);
    }

    public function adminUpdate(Request $request, $id)
    {
        $this->requireAdmin();
        $request->validate([
            'code' => 'required|string|max:50|unique:map_waypoints,code,' . $id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:gate,junction,hall,landmark,facility',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);
        DB::table('map_waypoints')->where('id', $id)->update([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'is_active' => (bool) $request->is_active,
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true]);
    }

    public function adminDestroy($id)
    {
        $this->requireAdmin();
        DB::table('map_waypoints')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function adminRoutes()
    {
        $this->requireAdmin();
        $routes = DB::table('map_routes as r')
            ->join('map_waypoints as w1', 'w1.id', '=', 'r.from_waypoint_id')
            ->join('map_waypoints as w2', 'w2.id', '=', 'r.to_waypoint_id')
            ->select(
                'r.id',
                'r.from_waypoint_id as from_id',
                'r.to_waypoint_id as to_id',
                'w1.code as from_code',
                'w1.name as from_name',
                'w2.code as to_code',
                'w2.name as to_name',
                'r.distance_meters',
                'r.walk_time_seconds'
            )
            ->orderBy('w1.code')
            ->get();
        return response()->json(['routes' => $routes]);
    }

    public function adminStoreRoute(Request $request)
    {
        $this->requireAdmin();
        $request->validate([
            'from_waypoint_id' => 'required|integer|exists:map_waypoints,id',
            'to_waypoint_id' => 'required|integer|exists:map_waypoints,id|different:from_waypoint_id',
            'distance_meters' => 'required|numeric|min:1',
        ]);
        $exists = DB::table('map_routes')
            ->where(function ($q) use ($request) {
                $q->where('from_waypoint_id', $request->from_waypoint_id)
                  ->where('to_waypoint_id', $request->to_waypoint_id);
            })
            ->orWhere(function ($q) use ($request) {
                $q->where('from_waypoint_id', $request->to_waypoint_id)
                  ->where('to_waypoint_id', $request->from_waypoint_id);
            })
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Route tayari ipo'], 422);
        }
        $walkTime = (int) round($request->distance_meters / 1.3);
        DB::table('map_routes')->insert([
            'from_waypoint_id' => $request->from_waypoint_id,
            'to_waypoint_id' => $request->to_waypoint_id,
            'distance_meters' => $request->distance_meters,
            'walk_time_seconds' => $walkTime,
            'is_bidirectional' => 1,
            'created_at' => now(),
        ]);
        return response()->json(['success' => true]);
    }

    public function adminDestroyRoute($id)
    {
        $this->requireAdmin();
        DB::table('map_routes')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function adminAssignBooths(Request $request)
    {
        $this->requireAdmin();
        $waypoints = DB::table('map_waypoints')->where('is_active', 1)->get();
        $booths = DB::table('booths')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();
        if ($waypoints->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Hakuna waypoints active'], 422);
        }
        $assigned = 0;
        $skipped = 0;
        foreach ($booths as $booth) {
            $nearest = null;
            $nearestDist = INF;
            foreach ($waypoints as $wp) {
                $wpLat = $wp->latitude;
                $wpLng = $wp->longitude;
                if (!$wpLat || !$wpLng) continue;
                $lat1 = deg2rad($booth->latitude);
                $lat2 = deg2rad($wpLat);
                $dLat = deg2rad($wpLat - $booth->latitude);
                $dLng = deg2rad($wpLng - $booth->longitude);
                $a = sin($dLat/2)**2 + cos($lat1) * cos($lat2) * sin($dLng/2)**2;
                $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                $dist = 6371000 * $c;
                if ($dist < $nearestDist) {
                    $nearestDist = $dist;
                    $nearest = $wp;
                }
            }
            if ($nearest) {
                DB::table('booths')
                    ->where('boothID', $booth->boothID)
                    ->update(['nearest_waypoint_id' => $nearest->id]);
                $assigned++;
            } else {
                $skipped++;
            }
        }
        return response()->json([
            'success' => true,
            'assigned' => $assigned,
            'skipped' => $skipped,
            'total_booths' => $booths->count(),
            'message' => "$assigned booths zime-assign, $skipped zimerukwa (hakuna waypoint yenye GPS)",
        ]);
    }

    public function adminQrBatch()
    {
        $this->requireAdmin();
        $waypoints = DB::table('map_waypoints')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();
        $qrs = [];
        foreach ($waypoints as $wp) {
            $url = url('/live-map?from=' . $wp->code);
            $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(400)
                ->margin(1)
                ->errorCorrection('H')
                ->generate($url);
            $qrs[] = [
                'waypoint' => $wp,
                'qr_svg' => base64_encode($svg),
                'url' => $url,
            ];
        }
        return view('SAC.map.qr-batch', ['qrs' => $qrs]);
    }
}
