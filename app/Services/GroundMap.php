<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * SAMS's copy of the published Sabasaba ground map (storage/app/ground-map).
 *
 * varlecon.com stays the owner: edits made in SAMS go there first, so SAMS and
 * the visitor apps never disagree. If varlecon.com is unreachable, the last
 * copy is shown, or the one shipped with the code when there is none yet.
 */
class GroundMap
{
    private const KEEP_VERSIONS = 20;

    /** @return array{map:array,synced_at:?string} */
    public function current(): array
    {
        // Only one visitor per interval waits for varlecon.com, also when it is down.
        if (Cache::add($this->cacheKey(), 1, (int) config('ground_map.sync_seconds'))) {
            $this->sync();
        }

        $disk = Storage::disk('local');
        if ($disk->exists($this->path())) {
            $map = json_decode($disk->get($this->path()), true);
            if ($this->isMap($map)) {
                return ['map' => $map, 'synced_at' => date(DATE_ATOM, $disk->lastModified($this->path()))];
            }
        }

        return [
            'map' => json_decode(file_get_contents(resource_path('ground-map/saba-saba.json')), true),
            'synced_at' => null,
        ];
    }

    /** Copy the published map from varlecon.com. False = the old copy was kept. */
    public function sync(): bool
    {
        try {
            $response = Http::withOptions(['connect_timeout' => 3])->timeout(8)
                ->get(config('ground_map.api_url') . '/config', ['venue' => config('ground_map.venue')]);
            $map = $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            Log::warning('Ground map: varlecon.com unreachable: ' . $e->getMessage());

            return false;
        }

        if (!$this->isMap($map)) {
            Log::warning('Ground map: varlecon.com sent no usable map (HTTP ' . $response->status() . ').');

            return false;
        }

        $disk = Storage::disk('local');
        $json = json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $disk->put($this->path(), $json);

        // Every published version is kept, so a bad publish can be looked up and restored.
        $version = $this->dir() . '/versions/' . (int) ($map['configVersion'] ?? 0) . '.json';
        if (!$disk->exists($version)) {
            $disk->put($version, $json);
            $files = collect($disk->files($this->dir() . '/versions'))
                ->sortByDesc(fn ($f) => (int) basename($f, '.json'))->values();
            $disk->delete($files->slice(self::KEEP_VERSIONS)->all());
        }
        Cache::put($this->cacheKey(), 1, (int) config('ground_map.sync_seconds'));

        return true;
    }

    private function isMap($map): bool
    {
        return is_array($map)
            && ($map['venueId'] ?? null) === config('ground_map.venue')
            && !empty($map['zones']) && is_array($map['zones']);
    }

    private function dir(): string
    {
        return 'ground-map/' . config('ground_map.venue');
    }

    private function path(): string
    {
        return $this->dir() . '/current.json';
    }

    private function cacheKey(): string
    {
        return 'ground_map_checked.' . config('ground_map.venue');
    }
}
