<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\BookingMovement;
use App\Models\booking\booked_booths;
use App\Models\booking\booked_pavilions;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Models\companies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of booking movements.
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = BookingMovement::with(['company'])
            ->orderBy('created_at', 'DESC');

        if ($request->has('movement_type') && $request->movement_type != '') {
            $query->where('movement_type', $request->movement_type);
        }

        if ($request->has('company') && $request->company != '') {
            $query->where('companyID', $request->company);
        }

        $movements = $query->paginate(50);

        $companies = DB::table('companies')
            ->orderBy('companyName', 'ASC')
            ->where('status', 1)
            ->get();

        return view('SAC.movements.index', compact('movements', 'companies'));
    }

    /**
     * Show the form for relocating an exhibitor.
     */
    public function relocate($bookingType, $bookingId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        if ($bookingType === 'booth') {
            $booking = booked_booths::findOrFail($bookingId);
            $availableSpaces = booths::where('bookingStatus', 'AVAILABLE')
                ->get();
        } else {
            $booking = booked_pavilions::findOrFail($bookingId);
            $availableSpaces = pavilions::where('bookingStatus', 'AVAILABLE')
                ->get();
        }

        $company = companies::find($booking->companyID);

        return view('SAC.movements.relocate', compact('booking', 'availableSpaces', 'bookingType', 'company'));
    }

    /**
     * Store a relocation.
     */
    public function relocatePost(Request $request, $bookingType, $bookingId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'new_space_id' => 'required|string',
            'reason' => 'required|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            if ($bookingType === 'booth') {
                $booking = booked_booths::findOrFail($bookingId);
                $oldBoothId = $booking->boothID;

                // Mark old booth as available
                $oldBooth = booths::find($oldBoothId);
                if ($oldBooth) {
                    $oldBooth->update(['bookingStatus' => 'AVAILABLE']);
                }

                // Mark new booth as booked
                $newBooth = booths::findOrFail($request->new_space_id);
                $newBooth->update(['bookingStatus' => 'BOOKED']);

                // Update booking
                $booking->update(['boothID' => $request->new_space_id]);

                // Record movement
                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $oldBoothId,
                    'to_location' => $request->new_space_id,
                    'from_type' => 'BOOTH',
                    'to_type' => 'BOOTH',
                    'movement_type' => 'RELOCATED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            } else {
                $booking = booked_pavilions::findOrFail($bookingId);
                $oldPavilionId = $booking->pavilionID;

                $oldPavilion = pavilions::find($oldPavilionId);
                if ($oldPavilion) {
                    $oldPavilion->update(['bookingStatus' => 'AVAILABLE']);
                }

                $newPavilion = pavilions::findOrFail($request->new_space_id);
                $newPavilion->update(['bookingStatus' => 'BOOKED']);

                $booking->update([
                    'pavilionID' => $request->new_space_id,
                    'oldPavilionId' => $oldPavilionId,
                    'transferStatus' => 'TRANSFERRED',
                    'transferredBy' => Auth::id(),
                    'transferReasons' => $request->reason,
                ]);

                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $oldPavilionId,
                    'to_location' => $request->new_space_id,
                    'from_type' => 'PAVILION',
                    'to_type' => 'PAVILION',
                    'movement_type' => 'RELOCATED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('movements.index')
                ->with('success', 'Exhibitor relocated successfully!');
        } catch (\Throwable $th) {
            DB::rollback();
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Suspend a space (challenge iv).
     */
    public function suspend(Request $request, $bookingType, $bookingId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'reason' => 'required|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            if ($bookingType === 'booth') {
                $booking = booked_booths::findOrFail($bookingId);
                $booking->update(['booking_status' => 'SUSPENDED']);

                $booth = booths::find($booking->boothID);
                if ($booth) {
                    $booth->update(['bookingStatus' => 'SUSPENDED']);
                }

                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $booking->boothID,
                    'to_location' => null,
                    'from_type' => 'BOOTH',
                    'to_type' => null,
                    'movement_type' => 'SUSPENDED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            } else {
                $booking = booked_pavilions::findOrFail($bookingId);
                $booking->update(['transferStatus' => 'SUSPENDED']);

                $pavilion = pavilions::find($booking->pavilionID);
                if ($pavilion) {
                    $pavilion->update(['bookingStatus' => 'SUSPENDED']);
                }

                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $booking->pavilionID,
                    'to_location' => null,
                    'from_type' => 'PAVILION',
                    'to_type' => null,
                    'movement_type' => 'SUSPENDED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('movements.index')
                ->with('success', 'Space suspended successfully!');
        } catch (\Throwable $th) {
            DB::rollback();
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }

    /**
     * Release a suspended space (challenge vi).
     */
    public function release(Request $request, $bookingType, $bookingId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'reason' => 'required|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            if ($bookingType === 'booth') {
                $booking = booked_booths::findOrFail($bookingId);
                $booking->update(['booking_status' => 'RELEASED']);

                $booth = booths::find($booking->boothID);
                if ($booth) {
                    $booth->update(['bookingStatus' => 'AVAILABLE']);
                }

                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $booking->boothID,
                    'to_location' => null,
                    'from_type' => 'BOOTH',
                    'to_type' => null,
                    'movement_type' => 'RELEASED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            } else {
                $booking = booked_pavilions::findOrFail($bookingId);
                $booking->update(['transferStatus' => 'RELEASED']);

                $pavilion = pavilions::find($booking->pavilionID);
                if ($pavilion) {
                    $pavilion->update(['bookingStatus' => 'AVAILABLE']);
                }

                BookingMovement::create([
                    'bookingID' => $bookingId,
                    'companyID' => $booking->companyID,
                    'from_location' => $booking->pavilionID,
                    'to_location' => null,
                    'from_type' => 'PAVILION',
                    'to_type' => null,
                    'movement_type' => 'RELEASED',
                    'reason' => $request->reason,
                    'moved_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('movements.index')
                ->with('success', 'Space released successfully!');
        } catch (\Throwable $th) {
            DB::rollback();
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }

    /**
     * Admin view — see all bookings.
     */
    public function bookings(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $booths = booked_booths::with(['company'])
            ->orderBy('created_at', 'DESC')
            ->paginate(25);

        $pavilions = booked_pavilions::with(['company'])
            ->orderBy('created_at', 'DESC')
            ->paginate(25);

        $companies = DB::table('companies')
            ->orderBy('companyName', 'ASC')
            ->where('status', 1)
            ->get();

        return view('SAC.movements.bookings', compact('booths', 'pavilions', 'companies'));
    }
}