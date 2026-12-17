<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // ============================================================
        // SAC REPORTS GATES — Staff only (account_type = 1)
        // ============================================================
        Gate::define('View SAC Reports Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Participating Countries Report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Regions Councils Report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Year on Year Report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Main Sub Exhibitors Report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Registered Spaces Report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Applicants by Group Report', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // SAC MAP & SEARCH GATES — Wote walio-login
        // ============================================================
        Gate::define('View SAC Map Menu', function ($user) {
            return in_array($user->account_type, [1, 2, 3]);
        });
        Gate::define('View SAC Map', function ($user) {
            return in_array($user->account_type, [1, 2, 3]);
        });
        Gate::define('Search Exhibitors', function ($user) {
            return in_array($user->account_type, [1, 2, 3]);
        });

        // ============================================================
        // SAC FEATURES GATES — Staff only
        // ============================================================
        Gate::define('View SAC Features Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Discount Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Suspension Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Certificate Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Award Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View WHT Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Expired Invoices', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Contract Menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Booking Movements', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // OFF FAIR GATES — Staff only
        // ============================================================
        Gate::define('View Off Fair', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Space Categories', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Space Category Cost', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Spaces', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View All Off-Fair Utilities', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Activities', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Space Booking', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Customers', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('View Off Fair Booking Schedules', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // B2B ADMIN GATES — Staff only
        // ============================================================
        Gate::define('View B2B Revenue', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // B2B NETWORKING GATES — Exhibitor only (account_type = 2)
        // ============================================================
        Gate::define('View B2B Networking Menu', function ($user) {
            return $user->account_type == 2;
        });
        Gate::define('Access Exhibitor B2B', function ($user) {
            return $user->account_type == 2;
        });

        // ============================================================
        // SUB-EXHIBITORS GATE
        // ============================================================
        Gate::define('View Sub-Exhibitors', function ($user) {
            return in_array($user->account_type, [1, 2]);
        });

        // ============================================================
        // GATE::BEFORE — Global permission override
        // ============================================================
        // Order of checks:
        // 1. Exhibitor-only gates → respect account_type (null = use own Gate)
        // 2. Read-only roles → deny write operations only
        // 3. Super Admin → allow everything
        // 4. Regular staff (account_type=1) → allow everything
        // 5. Others → fall through to Spatie permissions
        // ============================================================
        Gate::before(function ($user, $ability) {
            // ────────────────────────────────────────────────────────
            // 1. EXHIBITOR-ONLY GATES — ACHA gate yenyewe iamue
            //    (hizi hazipaswi kupita kwa staff/admin)
            // ────────────────────────────────────────────────────────
            $exhibitorOnlyGates = [
                'View B2B Networking Menu',
                'Access Exhibitor B2B',
                'View B2B Revenue',
            ];
            if (in_array($ability, $exhibitorOnlyGates, true)) {
                return null;
            }

            // ────────────────────────────────────────────────────────
            // 2. READ-ONLY ROLES — Block write operations only
            //    Hawa wanaweza kuona (read) lakini hawawezi kubadilisha
            // ────────────────────────────────────────────────────────
            $readOnlyRoles = [
                'Internal Auditor',
                'Badges Printer',
                'Uploader',
            ];
            if ($user->hasAnyRole($readOnlyRoles)) {
                // Block destructive/write operations
                $writePatterns = [
                    '/\bDelete\b/i',
                    '/\bCreate\b/i',
                    '/\bUpdate\b/i',
                    '/\bApprove\b/i',
                    '/\bReject\b/i',
                    '/\bCancel\b/i',
                    '/\bTransfer\b/i',
                    '/\bReset\b/i',
                    '/\bSuspend\b/i',
                    '/\bBlock\b/i',
                    '/\bUnBlock\b/i',
                ];
                foreach ($writePatterns as $pattern) {
                    if (preg_match($pattern, $ability)) {
                        return false;  // Deny write operations
                    }
                }
                // Read operations continue to Spatie check
                return null;
            }

            // ────────────────────────────────────────────────────────
            // 3. SUPER ADMIN — Full access
            // ────────────────────────────────────────────────────────
            if ($user->hasRole('Super Admin')) {
                return true;
            }

            // ────────────────────────────────────────────────────────
            // 4. REGULAR STAFF (account_type = 1) — Full access
            // ────────────────────────────────────────────────────────
            if ($user->account_type == 1) {
                return true;
            }

            // ────────────────────────────────────────────────────────
            // 5. EXTERNAL USERS (account_type = 2) — Use Spatie permissions
            // ────────────────────────────────────────────────────────
            return null;
        });
    }
}