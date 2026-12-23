<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Which companies a user may open and change. Staff (account_type 1) are not
 * limited here; their permissions decide. Everyone else gets only the companies
 * they are linked to, and the associate companies under those.
 */
class CompanyAccess
{
    /** Companies the user is linked to directly. */
    public static function linkedIds($user)
    {
        return DB::table('company_admins')->where('adminId', $user->user_uuid)->pluck('companyId')
            ->push($user->myCompany)
            ->push($user->user_uuid) // old accounts share their company's ID
            ->filter()->unique()->values();
    }

    public static function isStaff($user): bool
    {
        return $user && $user->account_type == 1;
    }

    public static function allows($user, $companyID): bool
    {
        if (!$user || !$companyID) {
            return false;
        }
        if (self::isStaff($user)) {
            return true;
        }
        $linked = self::linkedIds($user);

        return $linked->contains((string) $companyID)
            || DB::table('companies')->where('companyID', (string) $companyID)->whereIn('associate_company', $linked)->exists();
    }

    /** May the user open this other user's details? Only for people of the same company. */
    public static function allowsUser($user, $userUuid): bool
    {
        if (self::isStaff($user) || $user->user_uuid === $userUuid) {
            return true;
        }
        $linked = self::linkedIds($user);

        return DB::table('company_admins')->where('adminId', $userUuid)->whereIn('companyId', $linked)->exists()
            || DB::table('users')->where('user_uuid', $userUuid)->whereIn('myCompany', $linked)->exists();
    }

    public static function refuse(string $message = 'You can only open and change companies linked to your account.')
    {
        return redirect()->route('mycompanies')->with('fail', $message);
    }
}
