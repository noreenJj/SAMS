<?php

namespace App\Http\Controllers\settings;

use App\Http\Controllers\Controller;
use App\Models\setting\DefaultSettings;
use App\Models\settings\events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DefaultSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->user()->cannot('View Default Settings',Role::class))
        {
            return back()->with('fail','You do not have permission to perform this Action');
        }
        $settings=DefaultSettings::get();
        $events=events::orderBy('event_start_date','DESC')->get();
        return view('settings.defaultSettings',compact('settings','events'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\setting\DefaultSettings  $defaultSettings
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DefaultSettings $defaultSettings)
    {
        if($request->user()->cannot('Create Default Settings',User::class))
        {
            return back()->with('fail','You do not have permission to perform this Action');
        }
        //

       try {
        if ($request->default_setting_id!=0) {
            DefaultSettings::find($request->default_setting_id)->update([
                'notification_channel'=>$request->notification_channel,
                'setting_created_by'=>Auth::user()->user_uuid,
                'invoice_deadline_date'=>$request->invoice_deadline_date,
                'invoice_other_information'=>$request->invoice_other_information,
                'system_title'=>$request->system_title,
                'system_version'=>$request->system_version,
                'self_printing'=>$request->self_printing,
                'badging_event'=>$request->badging_event,
                'active_event'=>$request->active_event,
                'print_notification'=>$request->print_notification,
            ]);
        }
        else{
            DefaultSettings::create([
                'default_setting_id'=>Str::uuid(),
                'notification_channel'=>$request->notification_channel,
                'setting_created_by'=>Auth::user()->user_uuid,
                'invoice_deadline_date'=>$request->invoice_deadline_date,
                'invoice_other_information'=>$request->invoice_other_information,
                'system_title'=>$request->system_title,
                'system_version'=>$request->system_version,
                'self_printing'=>$request->self_printing,
                'badging_event'=>$request->badging_event,
                'active_event'=>$request->active_event,
                'print_notification'=>$request->print_notification,
            ]);
        }
        return back()->with('success', 'Setting Updated successfully!');

       } catch (\Throwable $th) {
        return back()->with('fail','Something went wrong!'.$th->getMessage());
       }

    }

}
