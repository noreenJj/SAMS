<?php

namespace App\Http\Controllers\booking;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\booking\booked_pavilions;
use App\Models\settings\events;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Services\ExtraSpaceFee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

/**
 * Read-only view of who occupies which space in the current event.
 *
 * "Booked" comes only from booked_pavilions rows, because the bookingStatus flag on
 * booths and pavilions does not say whether a space is booked. "Free" follows the same
 * rule as the staff booking screen: not booked, in an UNRESERVED pavilion, and not a
 * booth removed from the layout (SUNSPENDED). Removed booths and pavilions are left out
 * unless someone still holds a booking on them.
 *
 * Uses transfer-booking, not Book Space: every Customer account has Book Space, and this
 * page shows other exhibitors' balances and phone numbers.
 */
class SpaceOccupancyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->user()->cannot('transfer-booking', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }
        session(['moduleNo' => 1]);

        $event = events::where('event_status', 1)->first(['event_id', 'event_name']);
        if (! $event) {
            return back()->with('fail', 'There is no active event.');
        }

        [$categories, $bookings] = $this->occupancy($event->event_id);

        return view('booking.SpaceOccupancy', [
            'event' => $event,
            'categories' => $categories,
            'totals' => $this->counts($this->allUnits($categories)),
            'exhibitors' => $bookings->flatten(1)->pluck('companyID')->unique()->count(),
            'balances' => $this->balances($bookings->flatten(1)),
        ]);
    }

    /** Downloads what the page is showing: the same status, category and search. */
    public function export(Request $request)
    {
        if ($request->user()->cannot('transfer-booking', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $event = events::where('event_status', 1)->first(['event_id', 'event_name']);
        if (! $event) {
            return back()->with('fail', 'There is no active event.');
        }

        $status = in_array($request->status, ['booked', 'free', 'closed', 'due'], true) ? $request->status : 'all';
        $terms = array_filter(preg_split('/\s+/', Str::lower(trim((string) $request->q))));

        [$categories] = $this->occupancy($event->event_id);
        $units = $this->allUnits($categories->when($request->category, function ($all) use ($request) {
            return $all->where('slug', $request->category);
        }))->filter(function ($unit) use ($status, $terms) {
            $matches = $status === 'all' || ($status === 'due' ? $unit['due'] : $unit['state'] === $status);

            return $matches && collect($terms)->every(function ($term) use ($unit) {
                return Str::contains($unit['search'], $term);
            });
        })->values();

        $rows = $units->flatMap(function ($unit) {
            return $this->exportRows($unit);
        })->values();
        $rows->push(['Total', '', count($units).' spaces', round($units->sum(function ($unit) {
            return (float) $unit['size'];
        }), 2)] + array_fill(4, 9, ''));

        $titles = ['all' => 'All spaces', 'booked' => 'Booked', 'free' => 'Free to book', 'closed' => 'Not open', 'due' => 'Balance due'];
        $headings = ['Category', 'Pavilion', 'Space', 'Size (m2)', 'Status', 'Street', 'Allowed sectors', 'Company', 'Registration no.', 'Phone', 'Invoice', 'Payment', 'Balance due'];

        return Excel::download(
            new ReportExport($titles[$status], $headings, $rows, true),
            'space-occupancy-'.Str::slug($titles[$status]).'-'.date('Y-m-d').'.xlsx'
        );
    }

    /** One row per occupant, or one row for an empty space. */
    private function exportRows(array $unit): array
    {
        $space = [$unit['category'], $unit['pavilion'], $unit['label'], (float) $unit['size'],
            ['booked' => 'Booked', 'free' => 'Free', 'closed' => 'Not open'][$unit['state']], $unit['street']];

        if ($unit['occupants']->isEmpty()) {
            return [array_merge($space, [$unit['state'] === 'free' ? $unit['allowed'] : '', '', '', '', '', '', ''])];
        }

        return $unit['occupants']->map(function ($who) use ($space) {
            return array_merge($space, ['', $who->companyName, $who->registrationID, $who->companyPhone, $who->advice_note_id, ucfirst($who->payment),
                $who->balance >= 0.01 ? number_format($who->balance, 2).' '.$who->currency : '']);
        })->all();
    }

    private function allUnits($categories)
    {
        return $categories->pluck('whole')->flatten(1)->pluck('units')->flatten(1)
            ->merge($categories->pluck('shared')->flatten(1)->pluck('units')->flatten(1));
    }

    /** Every space in the event, grouped by category, with the bookings that occupy them. */
    private function occupancy(string $eventId): array
    {
        $bookings = $this->bookings($eventId);
        $bookedIds = $bookings->keys();

        $boothRows = booths::query()
            ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->where('space_categories.category_event', $eventId)
            ->where(function ($query) use ($bookedIds) {
                $query->where(function ($inLayout) {
                    $inLayout->where('pavilions.space_status', '!=', 'SUNSPENDED')
                        ->where(function ($booth) {
                            $booth->whereNull('booths.bookingStatus')
                                ->orWhere('booths.bookingStatus', '!=', 'SUNSPENDED');
                        });
                })->orWhereIn('booths.boothID', $bookedIds);
            })
            ->toBase()
            ->get(['booths.boothID', 'booths.pavilionID', 'booths.boothNo', 'booths.boothSize', 'booths.bookingStatus'])
            ->groupBy('pavilionID');

        $pavilionRows = pavilions::query()
            ->leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->leftJoin('streets', 'pavilions.spaceStreet', '=', 'streets.streetId')
            ->where('space_categories.category_event', $eventId)
            ->where(function ($query) use ($bookedIds, $boothRows) {
                $query->where('pavilions.space_status', '!=', 'SUNSPENDED')
                    ->orWhereIn('pavilions.pavilionID', $bookedIds)
                    ->orWhereIn('pavilions.pavilionID', $boothRows->keys());
            })
            ->toBase()
            ->get([
                'pavilions.pavilionID', 'pavilions.pavilionName', 'pavilions.pavilion_size',
                'pavilions.space_status', 'pavilions.allowedForBooking', 'space_categories.category_name',
                'streets.streetName',
            ]);

        $categories = $pavilionRows
            ->groupBy('category_name')
            ->map(function ($rows, $name) use ($boothRows, $bookings) {
                $pavilions = $rows
                    ->map(function ($row) use ($boothRows, $bookings) {
                        return $this->pavilion($row, $boothRows->get($row->pavilionID, collect()), $bookings);
                    })
                    ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                    ->partition(function ($pavilion) {
                        return $pavilion['counts']['closed'] < $pavilion['counts']['total'];
                    })
                    ->flatten(1);

                return [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'whole' => $pavilions->where('shared', false)->values(),
                    'shared' => $pavilions->where('shared', true)->values(),
                    'counts' => $this->counts($pavilions->pluck('units')->flatten(1)),
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return [$categories, $bookings];
    }

    /** Current-event bookings with client and invoice details, keyed by the space they occupy. */
    private function bookings(string $eventId)
    {
        $rows = booked_pavilions::query()
            ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
            ->leftJoin('advice_notes', 'booked_pavilions.advice_note_id', '=', 'advice_notes.advice_note_id')
            ->where('booked_pavilions.exhibition_year', $eventId)
            ->toBase()
            ->get([
                'booked_pavilions.bookingID', 'booked_pavilions.pavilionID', 'booked_pavilions.companyID', 'booked_pavilions.advice_note_id',
                'booked_pavilions.transferStatus', 'booked_pavilions.oldPavilionId', 'booked_pavilions.booking_status',
                'companies.companyName', 'companies.registrationID', 'companies.companyPhone',
                'advice_notes.total_amount', 'advice_notes.amount_paid', 'advice_notes.currency',
            ]);

        $oldIds = $rows->pluck('oldPavilionId')->filter()->unique();
        $oldNames = booths::whereIn('boothID', $oldIds)->pluck('boothNo', 'boothID')
            ->union(pavilions::whereIn('pavilionID', $oldIds)->pluck('pavilionName', 'pavilionID'));

        $extras = ExtraSpaceFee::invoices($rows->pluck('bookingID')->filter());

        return $rows->map(function ($row) use ($oldNames, $extras) {
            // A move to a dearer space has its own invoice, so the space is only paid when both are.
            $row->extras = $extras->get($row->bookingID, collect());
            $total = (float) $row->total_amount + $row->extras->sum(fn ($extra) => (float) $extra->total_amount);
            $paid = (float) $row->amount_paid + $row->extras->sum(fn ($extra) => (float) $extra->amount_paid);
            $row->balance = max($total - $paid, 0);
            $row->payment = ! $row->advice_note_id ? 'none'
                : ($row->balance < 0.01 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'));
            $row->movedFrom = $oldNames->get($row->oldPavilionId);

            return $row;
        })->groupBy('pavilionID');
    }

    /** One pavilion: a shared one holds its booths as units; a whole space is its own single unit. */
    private function pavilion($row, $boothRows, $bookings): array
    {
        $open = $row->space_status === 'UNRESERVED';
        $shared = $boothRows->isNotEmpty();
        $location = collect([$shared ? 'Pavilion: '.$row->pavilionName : 'Standalone space', $row->streetName])
            ->filter()->implode(' · ');

        $units = $shared
            ? $boothRows->map(function ($booth) use ($row, $bookings, $open, $location) {
                $bookable = $open && $booth->bookingStatus !== null && $booth->bookingStatus !== 'SUNSPENDED';

                return $this->unit($booth->boothID, $booth->boothNo, $booth->boothSize, $bookable, $row, $bookings, $location);
            })->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values()
            : collect([$this->unit($row->pavilionID, $row->pavilionName, $row->pavilion_size, $open, $row, $bookings, $location)]);

        return [
            'name' => $row->pavilionName,
            'size' => $row->pavilion_size,
            'shared' => $shared,
            'units' => $units,
            'counts' => $this->counts($units),
        ];
    }

    private function unit(string $id, ?string $label, $size, bool $bookable, $pavilion, $bookings, string $location): array
    {
        $occupants = $bookings->get($id, collect())->values();

        $search = $occupants->flatMap(function ($occupant) {
            return [$occupant->companyName, $occupant->registrationID, $occupant->companyPhone, $occupant->advice_note_id];
        })->push($label, $pavilion->pavilionName, $pavilion->category_name, $pavilion->streetName)->filter()->implode(' ');

        return [
            'label' => $label,
            'size' => $size,
            'state' => $occupants->isNotEmpty() ? 'booked' : ($bookable ? 'free' : 'closed'),
            'occupants' => $occupants,
            'due' => $occupants->contains(function ($occupant) {
                return in_array($occupant->payment, ['partial', 'unpaid'], true);
            }),
            'allowed' => $pavilion->allowedForBooking,
            'category' => $pavilion->category_name,
            'pavilion' => $label === $pavilion->pavilionName ? '' : $pavilion->pavilionName,
            'street' => $pavilion->streetName,
            'location' => $location,
            'search' => Str::lower($search),
        ];
    }

    private function counts($units): array
    {
        return [
            'total' => $units->count(),
            'booked' => $units->where('state', 'booked')->count(),
            'free' => $units->where('state', 'free')->count(),
            'closed' => $units->where('state', 'closed')->count(),
            'due' => $units->where('due', true)->count(),
            'free_size' => $units->where('state', 'free')->sum(function ($unit) {
                return (float) $unit['size'];
            }),
        ];
    }

    /** Outstanding money per currency. One invoice can cover several spaces, so each is counted once. */
    private function balances($bookings)
    {
        // One invoice can cover several spaces, so count each invoice once, transfer invoices included.
        return $bookings->flatMap(function ($booking) {
            return $booking->extras->map(fn ($extra) => ['id' => $extra->advice_note_id, 'currency' => $extra->currency, 'due' => $extra->due])
                ->push(['id' => $booking->advice_note_id, 'currency' => $booking->currency,
                    'due' => max((float) $booking->total_amount - (float) $booking->amount_paid, 0)]);
        })->filter(fn ($invoice) => $invoice['id'] && $invoice['due'] >= 0.01)
            ->unique('id')->groupBy('currency')->map(fn ($invoices) => $invoices->sum('due'));
    }
}
