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
        Gate::define('view-sac-reports-menu', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-participating-countries-report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-regions-councils-report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-year-on-year-report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-main-sub-exhibitors-report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-registered-spaces-report', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-applicants-by-group-report', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // OFF FAIR GATES — Staff only
        // ============================================================
        Gate::define('view-off-fair', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-space-categories', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-space-category-cost', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-spaces', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-all-off-fair-utilities', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-activities', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-space-booking', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-customers', function ($user) {
            return $user->account_type == 1;
        });
        Gate::define('view-off-fair-booking-schedules', function ($user) {
            return $user->account_type == 1;
        });

        // ============================================================
        // B2B NETWORKING GATES — Exhibitor only (account_type = 2)
        // ============================================================
        Gate::define('view-b2b-networking-menu', function ($user) {
            return $user->account_type == 2;
        });
        Gate::define('access-exhibitor-b2b', function ($user) {
            return $user->account_type == 2;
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
                'view-b2b-networking-menu',
                'access-exhibitor-b2b',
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
                    '/^(delete|create|update|approve|reject|cancel|transfer|reset|suspend|block|unblock)-/i',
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