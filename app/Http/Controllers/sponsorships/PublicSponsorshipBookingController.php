<?php

namespace App\Http\Controllers\sponsorships;

use App\Http\Controllers\Controller;
use App\Models\settings\events;
use App\Models\sponsorships\PackageGroup;
use App\Models\sponsorships\sponsorship_packages;
use Illuminate\Http\Request;

class PublicSponsorshipBookingController extends Controller
{
    public function sponsorshipPackageGroups(Request $request)
    {
        $event = events::where('event_status', 1)->first();
        $packageCounts = sponsorship_packages::where('packageStatus', 'PUBLISHED')
            ->whereNotNull('packageGroup')
            ->selectRaw('packageGroup, COUNT(*) as total')
            ->groupBy('packageGroup')
            ->pluck('total', 'packageGroup');

        $spaceCategories = PackageGroup::get()
            ->sortByDesc(function ($group) {
                if (preg_match('/(\d+)/', (string) $group->packageGroupName, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->values()
            ->map(function ($group) use ($packageCounts) {
                $group->publishedPackageCount = (int) ($packageCounts[$group->packageGroupId] ?? 0);
                $group->benefitLines = collect(preg_split('/\r\n|\r|\n/', (string) $group->packageGroupDescription))
                    ->map(function ($line) {
                        return trim($line, " \t,");
                    })
                    ->filter()
                    ->values();

                return $group;
            });

        return view('sponsorship.PublicPages.SponsorshipPackageGroups', compact('spaceCategories', 'event'));
    }

    public function sponsorshipPackageList(Request $request, $packageGroupId)
    {
        $event = events::where('event_status', 1)->first();
        $spaceCategories = PackageGroup::where('packageGroupId', $packageGroupId)->first();

        if (!$spaceCategories) {
            abort(404);
        }

        $spaceCategories->benefitLines = collect(preg_split('/\r\n|\r|\n/', (string) $spaceCategories->packageGroupDescription))
            ->map(function ($line) {
                return trim($line, " \t,");
            })
            ->filter()
            ->values();

        $packages = sponsorship_packages::where('packageGroup', $packageGroupId)
            ->where('packageStatus', 'PUBLISHED')
            ->orderBy('package_amount', 'DESC')
            ->get();

        return view('sponsorship.PublicPages.SponsorshipPackageList', compact('spaceCategories', 'packages', 'event'));
    }
}
