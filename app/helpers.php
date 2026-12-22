<?php
// app/helpers.php — helper ya kujua URL sahihi kutoka menu link

if (!function_exists('menu_link_url')) {
    /**
     * Convert menu link to proper URL.
     * If link matches a route name, use route(); else treat as URI.
     */
    function menu_link_url(?string $link): string
    {
        if (empty($link) || $link === '#') {
            return '#';
        }

        // Full URL already
        if (preg_match('#^https?://#i', $link)) {
            return $link;
        }

        // Try route name first
        try {
            if (\Illuminate\Support\Facades\Route::has($link)) {
                return route($link);
            }
        } catch (\Throwable $e) {
            // ignore
        }

        // Fall back to URI
        return url(ltrim($link, '/'));
    }
}

if (!function_exists('menu_link_is_active')) {
    /**
     * Whether the current request matches a menu link or one of its child paths.
     */
    function menu_link_is_active(?string $link): bool
    {
        if (empty($link) || $link === '#') {
            return false;
        }

        $path = trim((string) parse_url(menu_link_url($link), PHP_URL_PATH), '/');
        if ($path === '') {
            return false;
        }

        $current = trim(request()->path(), '/');

        return $current === $path || str_starts_with($current, $path . '/');
    }
}