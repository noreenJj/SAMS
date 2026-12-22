<?php

namespace App\Support;

use App\Models\companies;
use App\Models\Companies\CompanyAdmin;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Models\space\space_categories;
use Illuminate\Contracts\Auth\Authenticatable;

class SpaceCategoryBookingAccess
{
    public const LOCAL = 'Local';
    public const FOREIGN = 'Foreign';
    public const JOINT = 'Joint';

    public static function types(): array
    {
        return [self::LOCAL, self::FOREIGN, self::JOINT];
    }

    public static function normalize(?string $type): string
    {
        return in_array($type, self::types(), true) ? $type : self::JOINT;
    }

    public static function isStaff(?Authenticatable $user): bool
    {
        return $user && (int) $user->account_type === 1;
    }

    public static function userCompanyIds(?Authenticatable $user)
    {
        if (!$user) {
            return collect();
        }

        return CompanyAdmin::where('adminId', $user->user_uuid)->pluck('companyId');
    }

    public static function hasCompanyAdmin(?Authenticatable $user): bool
    {
        return self::userCompanyIds($user)->isNotEmpty();
    }

    public static function companyHasVerifiedTin($company): bool
    {
        if (!$company) {
            return false;
        }

        return strtoupper((string) $company->tinStatus) === 'VERIFIED'
            && trim((string) $company->tinNo) !== '';
    }

    public static function hasVerifiedTinCompany(?Authenticatable $user): bool
    {
        $companyIds = self::userCompanyIds($user);
        if ($companyIds->isEmpty()) {
            return false;
        }

        return companies::whereIn('companyID', $companyIds)
            ->where('tinStatus', 'VERIFIED')
            ->whereNotNull('tinNo')
            ->where('tinNo', '!=', '')
            ->exists();
    }

    public static function canViewCategory(?Authenticatable $user, ?string $categoryType): bool
    {
        if (self::isStaff($user)) {
            return true;
        }

        $type = self::normalize($categoryType);

        if ($type === self::JOINT) {
            return true;
        }

        if ($type === self::FOREIGN) {
            return self::hasCompanyAdmin($user);
        }

        return self::hasVerifiedTinCompany($user);
    }

    public static function canBookCompany(?Authenticatable $user, $company, ?string $categoryType): bool
    {
        if (!$user || !$company) {
            return false;
        }

        if (!self::isStaff($user)) {
            $ownsCompany = CompanyAdmin::where('adminId', $user->user_uuid)
                ->where('companyId', $company->companyID)
                ->exists();
            if (!$ownsCompany) {
                return false;
            }
        }

        if (self::normalize($categoryType) === self::LOCAL) {
            return self::companyHasVerifiedTin($company);
        }

        return true;
    }

    public static function categoryFromSpaceId(?string $spaceId): ?space_categories
    {
        if (!$spaceId) {
            return null;
        }

        $pavilion = pavilions::find($spaceId);
        if (!$pavilion) {
            $booth = booths::find($spaceId);
            $pavilion = $booth ? pavilions::find($booth->pavilionID) : null;
        }

        if (!$pavilion) {
            return null;
        }

        return space_categories::find($pavilion->pavilionCategory);
    }

    public static function denyMessage(?string $categoryType): string
    {
        $type = self::normalize($categoryType);

        if ($type === self::LOCAL) {
            return 'Local space categories are available only when at least one of your companies has a verified TIN.';
        }

        if ($type === self::FOREIGN) {
            return 'Foreign space categories are available only to company administrators.';
        }

        return 'You are not allowed to book this space category.';
    }
}
