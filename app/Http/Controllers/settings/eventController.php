<?php

namespace App\Http\Controllers\settings;

use App\Http\Controllers\Controller;
use App\Models\settings\events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class eventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * List events
     */
    public function index(Request $request)
    {
        if ($request->user()->cannot('view-events')) {
            return back()->with('fail', permission_denied_message('view-events'));
        }

        $events = events::includingHidden()->orderBy('event_start_date', 'DESC')->get([
            'event_id',
            'event_name',
            'event_location',
            'event_start_date',
            'event_end_date',
            'event_status',
            'event_descriptions',
            'visibility',
        ]);

        return view('settings.exhibition-events-settings', compact('events'));
    }

    /**
     * Switch active event explicitly
     */
    public function create(Request $request)
    {
        DB::transaction(function () use ($request) {

            events::includingHidden()->where('event_status', 1)->update(['event_status' => 0]);

            events::includingHidden()->where('event_id', $request->liveEvent)
                ->update(['event_status' => 1, 'visibility' => 1]);

            session(['liveEvent' => $request->liveEvent]);
        });

        return back()->with('success', 'Active event changed successfully.');
    }

    /**
     * Store new event
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('create-events')) {
            return back()->with('fail', permission_denied_message('create-events'));
        }

        $makeActive = $request->event_status === 'on';
        $visible = $request->visibility === 'on' || $makeActive;

        DB::transaction(function () use ($request, $makeActive, $visible) {

            if ($makeActive) {
                events::includingHidden()->where('event_status', 1)->update(['event_status' => 0]);
            }

            events::includingHidden()->create([
                'event_id'           => Str::uuid(),
                'event_name'         => $request->event_name,
                'event_location'     => $request->event_location,
                'event_start_date'   => $request->event_start_date,
                'event_end_date'     => $request->event_end_date,
                'event_descriptions' => $request->event_descriptions,
                'event_status'       => $makeActive ? 1 : 0,
                'visibility'         => $visible ? 1 : 0,
            ]);
        });

        $this->ensureSingleActiveEvent();
        $this->syncLiveEventSession();

        return back()->with('success', 'Event created successfully.');
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        if ($request->user()->cannot('update-events')) {
            return back()->with('fail', permission_denied_message('update-events'));
        }

        $event      = events::includingHidden()->findOrFail($id);
        $makeActive = $request->event_status === 'on';
        $visible    = $request->visibility === 'on' || $makeActive;

        if (!$visible && $event->event_status == 1 && !$makeActive) {
            return back()->with('fail', 'The active event must stay visible. Activate another event first.');
        }

        // Prevent deactivating the last active event
        if (!$makeActive && $event->event_status == 1) {
            $activeCount = events::includingHidden()->where('event_status', 1)->count();

            if ($activeCount <= 1) {
                return back()->with(
                    'fail',
                    'At least one event must remain active. Activate another event first.'
                );
            }
        }

        DB::transaction(function () use ($event, $request, $makeActive, $visible) {

            if ($makeActive) {
                events::includingHidden()->where('event_status', 1)
                    ->where('event_id', '!=', $event->event_id)
                    ->update(['event_status' => 0]);
            }

            $event->update([
                'event_name'         => $request->event_name,
                'event_location'     => $request->event_location,
                'event_start_date'   => $request->event_start_date,
                'event_end_date'     => $request->event_end_date,
                'event_descriptions' => $request->event_descriptions,
                'event_status'       => $makeActive ? 1 : 0,
                'visibility'         => $visible ? 1 : 0,
            ]);
        });

        $this->ensureSingleActiveEvent();
        $this->syncLiveEventSession();

        return back()->with('success', 'Event updated successfully.');
    }

    /**
     * Delete event
     */
    public function destroy(Request $request, $id)
    {
        if ($request->user()->cannot('delete-events')) {
            return back()->with('fail', permission_denied_message('delete-events'));
        }

        $event = events::includingHidden()->findOrFail($id);

        if ($event->event_status == 1) {
            $activeCount = events::includingHidden()->where('event_status', 1)->count();

            if ($activeCount <= 1) {
                return back()->with(
                    'fail',
                    'You cannot delete the only active event.'
                );
            }
        }

        try {
            $event->delete();
            return back()->with('success', 'Event deleted successfully.');
        } catch (\Throwable $th) {
            return back()->with(
                'fail',
                'Event cannot be deleted. It may be referenced by other records.'
            );
        }
    }

    /**
     * Final safety net
     */
    private function ensureSingleActiveEvent(): void
    {
        $activeEvents = events::includingHidden()->where('event_status', 1)
            ->orderBy('event_start_date', 'DESC')
            ->get();

        if ($activeEvents->count() === 0) {
            events::includingHidden()->orderBy('event_start_date', 'DESC')
                ->limit(1)
                ->update(['event_status' => 1, 'visibility' => 1]);
        }

        if ($activeEvents->count() > 1) {
            $keep = $activeEvents->first();

            events::includingHidden()->where('event_status', 1)
                ->where('event_id', '!=', $keep->event_id)
                ->update(['event_status' => 0]);
        }
    }

    private function syncLiveEventSession(): void
    {
        $activeEvent = events::includingHidden()->where('event_status', 1)->first();
        if ($activeEvent) {
            session(['liveEvent' => $activeEvent->event_id]);
        }
    }
}
