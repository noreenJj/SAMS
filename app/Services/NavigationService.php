<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NavigationService
{
    /**
     * Find shortest path using Dijkstra's algorithm.
     * 
     * @return array{success: bool, path: array, total_distance: float, total_walk_time: int}
     */
    public function findShortestPath(int $fromId, int $toId): array
    {
        $waypoints = DB::table('map_waypoints')->where('is_active', 1)->get()->keyBy('id');
        $routes = DB::table('map_routes')->get();

        if (!isset($waypoints[$fromId]) || !isset($waypoints[$toId])) {
            return ['success' => false, 'path' => [], 'message' => 'Waypoint haipo'];
        }

        // Build adjacency list
        $adj = [];
        foreach ($routes as $r) {
            $w = (float) $r->distance_meters;
            $t = (int) $r->walk_time_seconds;
            $adj[$r->from_waypoint_id][] = ['to' => (int)$r->to_waypoint_id, 'dist' => $w, 'time' => $t];
            if ($r->is_bidirectional) {
                $adj[$r->to_waypoint_id][] = ['to' => (int)$r->from_waypoint_id, 'dist' => $w, 'time' => $t];
            }
        }

        // Dijkstra
        $dist = [];
        $prev = [];
        $visited = [];
        foreach ($waypoints as $wp) { $dist[$wp->id] = INF; }
        $dist[$fromId] = 0;

        $pq = new \SplPriorityQueue();
        $pq->setExtractFlags(\SplPriorityQueue::EXTR_BOTH);
        $pq->insert($fromId, 0);

        while (!$pq->isEmpty()) {
            $node = $pq->extract();
            $u = $node['data'];
            if (isset($visited[$u])) continue;
            $visited[$u] = true;
            if ($u == $toId) break;

            if (!isset($adj[$u])) continue;
            foreach ($adj[$u] as $edge) {
                $v = $edge['to'];
                $alt = $dist[$u] + $edge['dist'];
                if ($alt < $dist[$v]) {
                    $dist[$v] = $alt;
                    $prev[$v] = ['from' => $u, 'dist' => $edge['dist'], 'time' => $edge['time']];
                    $pq->insert($v, -$alt);
                }
            }
        }

        if (!is_finite($dist[$toId])) {
            return ['success' => false, 'path' => [], 'message' => 'Hakuna njia inayounganisha maeneo haya'];
        }

        // Reconstruct path
        $path = [];
        $cur = $toId;
        while ($cur != $fromId) {
            if (!isset($prev[$cur])) break;
            array_unshift($path, [
                'waypoint' => [
                    'id' => $waypoints[$cur]->id,
                    'code' => $waypoints[$cur]->code,
                    'name' => $waypoints[$cur]->name,
                    'type' => $waypoints[$cur]->type,
                    'map_x' => (float) $waypoints[$cur]->map_x,
                    'map_y' => (float) $waypoints[$cur]->map_y,
                ],
                'distance' => $prev[$cur]['dist'],
                'walk_time' => $prev[$cur]['time'],
            ]);
            $cur = $prev[$cur]['from'];
        }
        array_unshift($path, [
            'waypoint' => [
                'id' => $waypoints[$fromId]->id,
                'code' => $waypoints[$fromId]->code,
                'name' => $waypoints[$fromId]->name,
                'type' => $waypoints[$fromId]->type,
                'map_x' => (float) $waypoints[$fromId]->map_x,
                'map_y' => (float) $waypoints[$fromId]->map_y,
            ],
            'distance' => 0,
            'walk_time' => 0,
        ]);

        return [
            'success' => true,
            'path' => $path,
            'total_distance' => round($dist[$toId], 1),
            'total_walk_time' => array_sum(array_column($path, 'walk_time')),
        ];
    }

    /**
     * Resolve a destination code (waypoint code OR booth number).
     */
    public function resolveDestination(string $query): ?int
    {
        // Try waypoint code
        $wp = DB::table('map_waypoints')->where('code', $query)->first();
        if ($wp) return (int) $wp->id;

        // Try booth number → nearest waypoint
        $booth = DB::table('booths')
            ->where('boothNo', $query)
            ->whereNotNull('nearest_waypoint_id')
            ->first();
        if ($booth) return (int) $booth->nearest_waypoint_id;

        return null;
    }
}