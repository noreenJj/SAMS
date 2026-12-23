<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Stops two bookings from taking the same space. A space is a booth or a whole hall,
 * and both are kept in booked_pavilions.pavilionID.
 *
 * Call lock() FIRST in the transaction, then taken(). A second booking for the same hall
 * waits at lock(). Any ordinary read before lock() would make taken() see old data.
 */
class SpaceGuard
{
    public static function lock(array $spaceIds): void
    {
        $halls = DB::table('booths')->whereIn('boothID', $spaceIds)->orderBy('boothID')->lockForUpdate()->pluck('pavilionID');
        DB::table('pavilions')->whereIn('pavilionID', $halls->merge($spaceIds)->unique()->values())
            ->orderBy('pavilionID')->lockForUpdate()->pluck('pavilionID');
    }

    /** Is any of these spaces taken, is its hall booked whole, or is a booth inside it booked? Held spaces count as taken. */
    public static function taken(array $spaceIds, ?string $eventId, ?string $exceptBookingId = null): bool
    {
        $related = collect($spaceIds)
            ->merge(DB::table('booths')->whereIn('boothID', $spaceIds)->pluck('pavilionID'))
            ->merge(DB::table('booths')->whereIn('pavilionID', $spaceIds)->pluck('boothID'))
            ->unique()->values();

        return DB::table('booked_pavilions')->whereIn('pavilionID', $related)->where('exhibition_year', $eventId)
            ->where('booking_status', '!=', 'RELEASED')
            ->when($exceptBookingId, fn ($query) => $query->where('bookingID', '!=', $exceptBookingId))
            ->exists();
    }
}
