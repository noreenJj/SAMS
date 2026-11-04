<?php

namespace App\Http\Controllers\booking;

use App\Http\Controllers\Controller;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use App\Models\settings\events;
use App\Models\space\pavilions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

/**
 * Put a paid booking on hold, then release its space so another client can book it.
 * Nothing is deleted and the paid invoice is not touched; every step is written to
 * booking_movements.
 */
class BookingSuspensionController extends Controller
{
    // move => [required current status, new status, logged action, permission]
    private const MOVES = [
        'hold' => [booked_pavilions::ACTIVE, booked_pavilions::ON_HOLD, 'ON_HOLD', 'suspend-booking'],
        'reinstate' => [booked_pavilions::ON_HOLD, booked_pavilions::ACTIVE, 'REINSTATED', 'suspend-booking'],
        'release' => [booked_pavilions::ON_HOLD, booked_pavilions::RELEASED, 'RELEASED', 'release-booking'],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function hold(Request $request, $bookingId)
    {
        return $this->move($request, $bookingId, 'hold');
    }

    public function reinstate(Request $request, $bookingId)
    {
        return $this->move($request, $bookingId, 'reinstate');
    }

    public function release(Request $request, $bookingId)
    {
        return $this->move($request, $bookingId, 'release');
    }

    /** Evidence is kept outside public/, so it can only be opened through this permission check. */
    public function document(Request $request, $movementId)
    {
        if ($request->user()->cannot('suspend-booking', Role::class) && $request->user()->cannot('release-booking', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $movement = BookingMovement::find($movementId);
        if (! $movement || ! $movement->document_path || ! Storage::exists($movement->document_path)) {
            return back()->with('fail', 'Document not found.');
        }

        return Storage::download($movement->document_path);
    }

    private function move(Request $request, string $bookingId, string $move)
    {
        [$from, $to, $action, $permission] = self::MOVES[$move];

        if ($request->user()->cannot($permission, Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $rules = ['reason' => 'required|string|max:2000'];
        if ($move === 'hold') {
            $rules += [
                'reason_type' => ['required', Rule::in(array_keys(BookingMovement::REASONS))],
                'reference' => 'required|string|max:191',
                'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ];
        }
        $validator = validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()->with('fail', $validator->errors()->first());
        }

        $path = $request->hasFile('document') ? $request->file('document')->store('booking-suspensions') : null;

        try {
            DB::transaction(function () use ($request, $bookingId, $move, $from, $to, $action, $path) {
                $booking = booked_pavilions::withReleased()->lockForUpdate()->findOrFail($bookingId);

                if ($booking->booking_status !== $from) {
                    throw new \DomainException("This booking is {$booking->booking_status}, expected {$from}.");
                }
                if (! $booking->advice_note_id) {
                    throw new \DomainException('Only a booking with an invoice can be changed.');
                }
                if ($booking->exhibition_year !== events::where('event_status', 1)->value('event_id')) {
                    throw new \DomainException('Only bookings for the current event can be changed.');
                }
                if ($move === 'hold') {
                    $this->guardReference($booking, $request);
                }
                if ($move === 'release') {
                    $this->guardSecondOfficer($booking);
                }

                $booking->update(['booking_status' => $to]);

                // Whole spaces also carry a 1/0 flag on pavilions; clear it so lists show the space as free.
                // For a booth this matches no pavilion and does nothing.
                if ($to === booked_pavilions::RELEASED) {
                    pavilions::where('pavilionID', $booking->pavilionID)->update(['bookingStatus' => 0]);
                }

                BookingMovement::create([
                    'movement_id' => (string) Str::uuid(),
                    'booking_id' => $booking->bookingID,
                    'action' => $action,
                    'from_status' => $from,
                    'to_status' => $to,
                    'reason_type' => $request->reason_type,
                    'reason' => $request->reason,
                    'reference' => $request->reference ? trim($request->reference) : null,
                    'document_path' => $path,
                    'done_by' => Auth::user()->user_uuid,
                ]);
            });
        } catch (\DomainException $e) {
            if ($path) {
                Storage::delete($path);
            }

            return back()->with('fail', $e->getMessage());
        } catch (\Throwable $th) {
            if ($path) {
                Storage::delete($path);
            }
            report($th);

            return back()->with('fail', config('Messages.500'));
        }

        return back()->with('success', config('Messages.200'));
    }

    /** A letter can cover several spaces of one company, but never another company's, or the same space twice. */
    private function guardReference(booked_pavilions $booking, Request $request): void
    {
        $used = BookingMovement::query()
            ->join('booked_pavilions', 'booking_movements.booking_id', '=', 'booked_pavilions.bookingID')
            ->where('booking_movements.reference', trim($request->reference))
            ->where('booking_movements.action', 'ON_HOLD')
            ->where(function ($query) use ($booking) {
                $query->where('booked_pavilions.companyID', '!=', $booking->companyID)
                    ->orWhere('booked_pavilions.bookingID', $booking->bookingID);
            })
            ->exists();

        if ($used) {
            throw new \DomainException('This reference has already been used.');
        }
    }

    /** The officer who put a booking on hold cannot also release it. */
    private function guardSecondOfficer(booked_pavilions $booking): void
    {
        $heldBy = BookingMovement::where('booking_id', $booking->bookingID)
            ->where('action', 'ON_HOLD')
            ->orderByDesc('created_at')
            ->value('done_by');

        if ($heldBy === Auth::user()->user_uuid && ! config('global.ALLOW_SAME_OFFICER_RELEASE')) {
            throw new \DomainException('A different officer must release this space.');
        }
    }
}
