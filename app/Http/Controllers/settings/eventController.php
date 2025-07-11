<?php

namespace App\Http\Controllers\settings;

use App\Http\Controllers\Controller;
use App\Models\settings\events;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class eventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        if ($request->user()->cannot('View Events', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }

            $events = events::orderBy('event_start_date', 'DESC')
                ->get(['event_name', 'event_start_date', 'event_end_date', 
                'event_status', 'event_id','event_descriptions','event_location']);
        
        return view('settings.exhibition-events-settings', compact('events'));
        //
    }

    public function create(Request $request){
        session(['liveEvent'=>$request->liveEvent]);
        // events::where('event_status',1)->update(['event_status'=>0]);
        // events::find(session('liveEvent'))->update(['event_status'=>1]);
        return back()->with('success','Event changed successfully!');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('Create Events', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }
        //
        if ($request->event_status == 'on') {
            $status = 1;
        } else {
            $status = 0;
        }
        $registered = events::create([
            'event_id' => Str::uuid(),
            'event_name' => $request->event_name,
            'event_location' => $request->event_location,
            'event_start_date' => $request->event_start_date,
            'event_end_date' => $request->event_end_date,
            'event_descriptions' => $request->event_descriptions,
            'event_status' => $status,
        ]);

        if ($registered) {
            return back()->with('success', 'Event created successfully!');
        } else {
            return back()->with('fail', 'Something went wrong!');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if ($request->user()->cannot('Update Events', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }
        //
        if ($request->event_status == 'on') {
            $status = 1;
        } else {
            $status = 0;
        }
        $event = events::find($id);
        $updated = $event->update([
            'event_name' => $request->event_name,
            'event_location' => $request->event_location,
            'event_start_date' => $request->event_start_date,
            'event_end_date' => $request->event_end_date,
            'event_descriptions' => $request->event_descriptions,
            'event_status' => $status,
        ]);
        if ($updated) {
            return back()->with('success', 'Event Updated successfully!');
        } else {
            return back()->with('fail', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        //
        if ($request->user()->cannot('Delete Events', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }
        //
        $event = events::find($id);
        try {
            if ($event->delete()) {
                return back()->with('success', 'Event Deleted successfully!');
            } else {
                return back()->with('fail', 'Something went wrong!');
            }
        } catch (\Throwable $th) {
            return back()->with('fail', "Event ca'nt be delete, It might be referenced to other child table. To delete this event erase all related child data.");
        }
    }
}
