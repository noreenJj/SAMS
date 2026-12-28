<?php

namespace App\Support;

use App\Models\booking\booked_pavilions;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Models\space\space_categories;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;

class BookingCategoryCatalog
{
    public static function forUser(?Authenticatable $user, $event): Collection
    {
        if (!$event) {
            return collect();
        }

        $categories = space_categories::orderBy('category_name', 'ASC')
            ->where('category_event', $event->event_id)
            ->get()
            ->filter(function ($category) use ($user) {
                return SpaceCategoryBookingAccess::canViewCategory($user, $category->categoryType);
            })
            ->values();

        if ($categories->isEmpty()) {
            return $categories;
        }

        $categoryIds = $categories->pluck('category_id');
        $spaces = pavilions::whereIn('pavilionCategory', $categoryIds)
            ->get(['pavilionID', 'pavilionCategory', 'space_status', 'numberOfPartitions']);

        $openSpaces = $spaces->where('space_status', 'UNRESERVED');
        $openIds = $openSpaces->pluck('pavilionID');

        $bookedPavilionIds = booked_pavilions::where('exhibition_year', $event->event_id)
            ->whereIn('pavilionID', $openIds)
            ->pluck('pavilionID')
            ->unique();

        $booths = booths::whereIn('pavilionID', $openIds)
            ->where('bookingStatus', '!=', 'SUNSPENDED')
            ->get(['boothID', 'pavilionID']);

        $bookedBoothIds = booked_pavilions::where('exhibition_year', $event->event_id)
            ->whereIn('pavilionID', $booths->pluck('boothID'))
            ->pluck('pavilionID')
            ->unique();

        $boothsByPavilion = $booths->groupBy('pavilionID');

        return $categories->map(function ($category) use ($spaces, $openSpaces, $bookedPavilionIds, $boothsByPavilion, $bookedBoothIds) {
            $categorySpaces = $spaces->where('pavilionCategory', $category->category_id);
            $categoryOpen = $openSpaces->where('pavilionCategory', $category->category_id);

            $availableCount = $categoryOpen->filter(function ($space) use ($bookedPavilionIds, $boothsByPavilion, $bookedBoothIds) {
                $partitions = (int) $space->numberOfPartitions;
                if ($partitions > 0) {
                    $pavilionBooths = $boothsByPavilion->get($space->pavilionID, collect());
                    $bookedBooths = $pavilionBooths->filter(function ($booth) use ($bookedBoothIds) {
                        return $bookedBoothIds->contains($booth->boothID);
                    })->count();

                    return $bookedBooths < $partitions;
                }

                return !$bookedPavilionIds->contains($space->pavilionID);
            })->count();

            $category->space_count = $categorySpaces->count();
            $category->open_count = $categoryOpen->count();
            $category->available_count = $availableCount;
            $category->categoryType = SpaceCategoryBookingAccess::normalize($category->categoryType);

            return $category;
        })->values();
    }
}
