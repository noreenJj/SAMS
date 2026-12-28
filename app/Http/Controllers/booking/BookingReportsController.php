<?php

namespace App\Http\Controllers\booking;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use App\Models\settings\events;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

/**
 * SAC minute items 1.1.1.6 (suspended exhibitors) and 1.1.2.5 (relocated exhibitors).
 * Both read booking_movements, filtered by event and by date range, and download as Excel.
 */
class BookingReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** 1.1.1.6: every hold, with what happened to it afterwards. */
    public function suspended(Request $request)
    {
        if ($request->user()->cannot('transfer-booking', Role::class)) {
            return back()->with('fail', permission_denied_message('transfer-booking'));
        }
        [$event, $from, $to] = $this->filters($request);

        $holds = $this->movements(['ON_HOLD'], $event, $from, $to);
        $outcomes = $this->outcomes($holds, 'ON_HOLD', ['REINSTATED', 'RELEASED']);
        $names = $this->spaceNames($holds->pluck('pavilionID'));
        $users = $this->userNames($holds->pluck('done_by')->merge($outcomes->pluck('done_by')));

        $rows = $holds->toBase()->map(function ($hold) use ($outcomes, $names, $users) {
            $outcome = $outcomes->get($hold->movement_id);

            return [
                $hold->created_at->format('Y-m-d H:i'),
                $hold->event_name,
                $hold->companyName,
                $hold->registrationID,
                $names->get($hold->pavilionID, ''),
                BookingMovement::REASONS[$hold->reason_type] ?? (string) $hold->reason_type,
                (string) $hold->reference,
                $hold->reason,
                $users->get($hold->done_by, ''),
                $outcome ? ['RELEASED' => 'Released', 'REINSTATED' => 'Reinstated'][$outcome->action] : 'Still on hold',
                $outcome ? $outcome->created_at->format('Y-m-d H:i') : '',
                $outcome ? $users->get($outcome->done_by, '') : '',
            ];
        });

        return $this->respond($request, 'Suspended exhibitors', 'booking_reports.suspended', [
            'Held on', 'Event', 'Company', 'Registration no.', 'Space', 'Reason', 'Reference', 'Details', 'Held by', 'Outcome', 'Outcome on', 'Outcome by',
        ], $rows, $event, $from, $to);
    }

    /** 1.1.2.5: every transfer between spaces, with the decision and any extra invoice. */
    public function relocated(Request $request)
    {
        if ($request->user()->cannot('transfer-booking', Role::class)) {
            return back()->with('fail', permission_denied_message('transfer-booking'));
        }
        [$event, $from, $to] = $this->filters($request);

        $requests = $this->movements(['TRANSFER_REQUESTED'], $event, $from, $to);
        $decisions = $this->outcomes($requests, 'TRANSFER_REQUESTED', ['TRANSFER_APPROVED', 'TRANSFER_REJECTED']);

        // Transfers made before the movement history existed only keep their latest move on the booking.
        $older = booked_pavilions::withReleased()
            ->join('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
            ->join('events', 'booked_pavilions.exhibition_year', '=', 'events.event_id')
            ->where('events.visibility', 1)
            ->whereNotNull('booked_pavilions.oldPavilionId')
            ->whereNotIn('booked_pavilions.bookingID', BookingMovement::where('action', 'TRANSFER_REQUESTED')->select('booking_id'))
            ->when($event, function ($query) use ($event) {
                return $query->where('booked_pavilions.exhibition_year', $event);
            })
            ->when($from, function ($query) use ($from) {
                return $query->where('booked_pavilions.updated_at', '>=', $from.' 00:00:00');
            })
            ->when($to, function ($query) use ($to) {
                return $query->where('booked_pavilions.updated_at', '<=', $to.' 23:59:59');
            })
            ->toBase()
            ->get(['booked_pavilions.oldPavilionId', 'booked_pavilions.pavilionID', 'booked_pavilions.transferStatus', 'booked_pavilions.transferReasons',
                'booked_pavilions.transferredBy', 'booked_pavilions.transferApprovedBy', 'booked_pavilions.updated_at',
                'companies.companyName', 'companies.registrationID', 'events.event_name']);

        $names = $this->spaceNames($requests->pluck('from_space')->merge($requests->pluck('to_space'))
            ->merge($older->pluck('oldPavilionId'))->merge($older->pluck('pavilionID')));
        $users = $this->userNames($requests->pluck('done_by')->merge($decisions->pluck('done_by'))
            ->merge($older->pluck('transferredBy'))->merge($older->pluck('transferApprovedBy')));
        $statuses = ['UNDER_REVIEW' => 'Under review', 'APPROVED' => 'Approved', 'APPROVED_TRANSFER' => 'Approved'];

        $rows = $requests->toBase()->map(function ($move) use ($decisions, $names, $users) {
            $decision = $decisions->get($move->movement_id);

            return [
                $move->created_at->format('Y-m-d H:i'),
                $move->event_name,
                $move->companyName,
                $move->registrationID,
                $names->get($move->from_space, ''),
                $names->get($move->to_space, ''),
                $move->reason,
                $users->get($move->done_by, ''),
                $decision ? ($decision->action === 'TRANSFER_APPROVED' ? 'Approved' : 'Rejected, moved back') : 'Under review',
                $decision ? $users->get($decision->done_by, '') : '',
                $decision && $decision->extra_invoice_id ? $decision->extra_invoice_id.' ('.$decision->currency.' '.number_format($decision->extra_amount, 2).' + VAT)' : '',
                'Full history',
            ];
        })->merge($older->map(function ($move) use ($names, $users, $statuses) {
            return [
                (string) Str::of($move->updated_at)->substr(0, 16),
                $move->event_name,
                $move->companyName,
                $move->registrationID,
                $names->get($move->oldPavilionId, ''),
                $names->get($move->pavilionID, ''),
                (string) $move->transferReasons,
                $users->get($move->transferredBy, ''),
                $statuses[$move->transferStatus] ?? (string) $move->transferStatus,
                $users->get($move->transferApprovedBy, ''),
                '',
                'Older transfer: last move only, date approximate',
            ];
        }))->sortByDesc(0)->values();

        return $this->respond($request, 'Relocated exhibitors', 'booking_reports.relocated', [
            'Requested on', 'Event', 'Company', 'Registration no.', 'From', 'To', 'Reason', 'Requested by', 'Decision', 'Decided by', 'Extra invoice', 'Record',
        ], $rows, $event, $from, $to);
    }

    /**
     * Pairs each opening step (a hold, a transfer request) with the step that closed it, keyed
     * by the opening step's id. Steps are walked in order per booking; on equal times the
     * opening step comes first, since it is always recorded before its outcome.
     */
    private function outcomes(Collection $openers, string $open, array $closes): Collection
    {
        $steps = BookingMovement::whereIn('booking_id', $openers->pluck('booking_id')->unique())
            ->whereIn('action', array_merge([$open], $closes))
            ->get()
            ->sort(function ($a, $b) use ($open) {
                return [$a->created_at->getTimestamp(), $a->action === $open ? 0 : 1]
                    <=> [$b->created_at->getTimestamp(), $b->action === $open ? 0 : 1];
            })
            ->groupBy('booking_id');

        $paired = collect();
        foreach ($steps as $bookingSteps) {
            $pending = null;
            foreach ($bookingSteps as $step) {
                if ($step->action === $open) {
                    $pending = $step;
                } elseif ($pending) {
                    $paired->put($pending->movement_id, $step);
                    $pending = null;
                }
            }
        }

        return $paired;
    }

    /** Event defaults to the active one; "all" means every event. Dates are optional. */
    private function filters(Request $request): array
    {
        $event = $request->has('event') ? $request->event : events::where('event_status', 1)->value('event_id');
        $date = function ($value) {
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value) ? $value : null;
        };

        return [$event === 'all' ? null : $event, $date($request->from), $date($request->to)];
    }

    private function movements(array $actions, ?string $event, ?string $from, ?string $to): Collection
    {
        return BookingMovement::query()
            ->join('booked_pavilions', 'booking_movements.booking_id', '=', 'booked_pavilions.bookingID')
            ->join('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
            ->join('events', 'booked_pavilions.exhibition_year', '=', 'events.event_id')
            ->where('events.visibility', 1)
            ->whereIn('booking_movements.action', $actions)
            ->when($event, function ($query) use ($event) {
                return $query->where('booked_pavilions.exhibition_year', $event);
            })
            ->when($from, function ($query) use ($from) {
                return $query->where('booking_movements.created_at', '>=', $from.' 00:00:00');
            })
            ->when($to, function ($query) use ($to) {
                return $query->where('booking_movements.created_at', '<=', $to.' 23:59:59');
            })
            ->orderByDesc('booking_movements.created_at')
            ->get(['booking_movements.*', 'booked_pavilions.pavilionID', 'companies.companyName', 'companies.registrationID', 'events.event_name']);
    }

    private function spaceNames(Collection $ids): Collection
    {
        $ids = $ids->filter()->unique()->values();

        return booths::leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')->whereIn('booths.boothID', $ids)
            ->get([DB::raw("CONCAT(booths.boothNo, ' (', pavilions.pavilionName, ')') as name"), 'booths.boothID as id'])->pluck('name', 'id')
            ->union(pavilions::whereIn('pavilionID', $ids)->pluck('pavilionName', 'pavilionID'));
    }

    private function userNames(Collection $ids): Collection
    {
        return User::whereIn('user_uuid', $ids->filter()->unique()->values())
            ->get(['user_uuid', 'first_name', 'last_name'])
            ->mapWithKeys(function ($user) {
                return [$user->user_uuid => trim($user->first_name.' '.$user->last_name)];
            });
    }

    private function respond(Request $request, string $title, string $route, array $headings, Collection $rows, ?string $event, ?string $from, ?string $to)
    {
        if ($request->boolean('export')) {
            return Excel::download(new ReportExport($title, $headings, $rows), Str::slug($title).'-'.date('Y-m-d').'.xlsx');
        }
        session(['moduleNo' => 1]);

        return view('booking.reports.booking-report', [
            'title' => $title,
            'route' => $route,
            'headings' => $headings,
            'rows' => $rows,
            'events' => events::orderByDesc('event_start_date')->get(['event_id', 'event_name']),
            'event' => $event ?? 'all',
            'from' => $from,
            'to' => $to,
        ]);
    }
}
