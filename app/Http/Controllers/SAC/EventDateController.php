<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventDateController extends Controller
{
    /**
     * Orodha ya events na tarehe zake
     */
    public function index()
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized — Admin only');
        }

        $events = DB::table('events')
            ->orderByDesc('event_start_date')
            ->get();

        return view('SAC.events.index', compact('events'));
    }

    /**
     * Edit event dates
     */
    public function edit($eventId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $event = DB::table('events')->where('event_id', $eventId)->first();

        if (!$event) {
            return back()->with('fail', 'Event not found');
        }

        return view('SAC.events.edit', compact('event'));
    }

    /**
     * Update event dates
     */
    public function update(Request $request, $eventId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_start_date' => 'required|date',
            'event_end_date' => 'required|date|after_or_equal:event_start_date',
            'event_status' => 'required|in:0,1',
        ]);

        $event = DB::table('events')->where('event_id', $eventId)->first();

        if (!$event) {
            return back()->with('fail', 'Event not found');
        }

        DB::table('events')->where('event_id', $eventId)->update([
            'event_name' => $request->event_name,
            'event_start_date' => $request->event_start_date,
            'event_end_date' => $request->event_end_date,
            'event_status' => $request->event_status,
            'event_updated_at' => now(),
        ]);

        // Angalia kama certificates zinapaswa kuwa visible
        $endDate = \Carbon\Carbon::parse($request->event_end_date);
        $visibleDate = $endDate->copy()->subDay();
        $isVisible = \Carbon\Carbon::now()->gte($visibleDate);

        $message = 'Event updated successfully. ';
        $message .= $isVisible 
            ? 'Certificates are now VISIBLE (1 day before event end).' 
            : 'Certificates will be visible from ' . $visibleDate->format('d M Y') . ' (1 day before event end).';

        return redirect()->route('sac.events.index')->with('success', $message);
    }
}