<?php

namespace App\Support;

use App\Models\companies;
use App\Models\Companies\CompanyAdmin;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;

class CompanyAccountLink
{
    public static function companyIds(?Authenticatable $user)
    {
        if (!$user) {
            return collect();
        }

        $ids = CompanyAdmin::where('adminId', $user->user_uuid)->pluck('companyId');
        if ($ids->isNotEmpty()) {
            return $ids->unique()->values();
        }

        return self::legacyCompanyIds($user);
    }

    public static function primaryCompany(?Authenticatable $user)
    {
        $ids = self::companyIds($user);
        if ($ids->isEmpty()) {
            return null;
        }

        return companies::whereIn('companyID', $ids)->first();
    }

    public static function ensureLinked(?Authenticatable $user): void
    {
        if (!$user || empty($user->user_uuid)) {
            return;
        }

        foreach (self::companyIds($user) as $companyId) {
            $exists = CompanyAdmin::where('adminId', $user->user_uuid)
                ->where('companyId', $companyId)
                ->exists();

            if (!$exists) {
                CompanyAdmin::create([
                    'referenceId' => (string) Str::uuid(),
                    'adminId' => $user->user_uuid,
                    'companyId' => $companyId,
                ]);
            }
        }

        if (empty($user->myCompany)) {
            $companyId = self::companyIds($user)->first();
            if ($companyId && isset($user->id)) {
                $user->myCompany = $companyId;
                $user->save();
            }
        }
    }

    private static function legacyCompanyIds(?Authenticatable $user)
    {
        $candidates = collect([
            $user->myCompany ?? null,
            $user->user_uuid ?? null,
        ])->filter()->unique()->values();

        if ($candidates->isEmpty()) {
            return collect();
        }

        return companies::whereIn('companyID', $candidates)->pluck('companyID')->unique()->values();
    }
}
