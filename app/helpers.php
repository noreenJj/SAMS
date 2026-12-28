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

if (!function_exists('permission_denied_message')) {
    /**
     * Build a permission-denied message that names the missing permission.
     */
    function permission_denied_message(?string $permission = null, ?string $baseMessage = null): string
    {
        $message = $baseMessage ?: 'You do not have permission to perform this Action';
        $permission = trim((string) $permission);

        if ($permission === '') {
            return $message;
        }

        if (stripos($message, 'Missing permission:') !== false) {
            return $message;
        }

        return rtrim($message, '.') . '. Missing permission: ' . $permission;
    }
}

if (!function_exists('startapp_module_definitions')) {
    /**
     * StartApp modules and the permission required to open each one.
     */
    function startapp_module_definitions(): array
    {
        return [
            'tradefair' => [
                'key' => 'tradefair',
                'permission' => 'view-startapp-tradefair-module',
                'title' => 'Tradefair',
                'description' => 'Space allocation, invoices, companies, and exhibition management.',
                'icon' => 'icon-office',
                'moduleNo' => 1,
            ],
            'etac' => [
                'key' => 'etac',
                'permission' => 'view-startapp-etac-module',
                'title' => 'eTAC',
                'description' => 'Gate collections and ticket management.',
                'icon' => 'icon-ticket',
                'moduleNo' => 3,
            ],
            'epermit' => [
                'key' => 'epermit',
                'permission' => 'view-startapp-epermit-module',
                'title' => 'e-Permit',
                'description' => 'Apply for and manage electronic permits.',
                'icon' => 'icon-certificate',
                'moduleNo' => 2,
            ],
        ];
    }
}

if (!function_exists('startapp_user_can_module')) {
    /**
     * Whether the user may open a StartApp module.
     */
    function startapp_user_can_module($user, string $module): bool
    {
        $definitions = startapp_module_definitions();
        if (!$user || !isset($definitions[$module])) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            return true;
        }

        try {
            return $user->hasPermissionTo($definitions[$module]['permission']);
        } catch (\Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('startapp_available_modules')) {
    /**
     * Modules the current user is allowed to open from StartApp.
     */
    function startapp_available_modules($user = null): array
    {
        $user = $user ?: auth()->user();
        $available = [];

        foreach (startapp_module_definitions() as $key => $module) {
            if (startapp_user_can_module($user, $key)) {
                $available[$key] = $module;
            }
        }

        return $available;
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