<?php

namespace App\Http\Controllers\FrontEnd\Booking;

use App\Http\Controllers\Controller;
use App\Models\booking\booked_pavilions;
use Illuminate\Http\Request;
use App\Models\settings\events;
use App\Models\space\booths;
use App\Models\space\space_categories;
use App\Models\space\pavilions;

class CustomerSpaceBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('booking.index');
        }

        $spaceCategories = space_categories::orderBy('category_name', 'ASC')
            ->leftJoin('events', 'space_categories.category_event', '=', 'events.event_id')
            ->where('event_status', 1)->where('events.visibility', 1)->get([
                'category_id',
                'category_name',
                'cost_one_msq',
                'type_of_currency',
                'category_icon',
                'event_name',
                'category_descriptions'
            ]);
        return view('FrontEnd.Public_Pages.OnFairBookings.ExhibitionSpaceCategories', compact('spaceCategories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $spaces = pavilions::leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')->get()->where('event', $request->event_id);
        return view('FrontEnd.Booking.exhibition_spaces', compact('spaces'));
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->user()) {
            return redirect()->route('event-booking-spaces.show', ['event_booking_space' => $id]);
        }

        $event = events::where('event_status', 1)->where('visibility', 1)->first();
        $category = space_categories::where('category_id', $id)->first();
        if (!$event || !$category || $category->category_event !== $event->event_id) {
            abort(404, 'Space category not found.');
        }

        $spaceCategories = space_categories::leftJoin('events', 'space_categories.category_event', '=', 'events.event_id')
            ->orderBy('category_name', 'ASC')
            ->where('category_id', '!=', $id)
            ->where('event_status', 1)->where('events.visibility', 1)->get();

        $spaces = pavilions::leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->where('space_status', 'UNRESERVED')
            ->where('category_event', $event->event_id)
            ->where('pavilionCategory', $id)
            ->orderBy('pavilionName', 'ASC')
            ->get([
                'pavilionName',
                'pavilions.pavilionID',
                'pavilion_size',
                'category_name',
                'cost_one_msq',
                'type_of_currency',
                'numberOfPartitions',
                'pavilionDescription',
            ]);

        $bookedPavilions = pavilions::where('pavilionCategory', $id)
            ->whereIn('pavilionID', booked_pavilions::where('exhibition_year', $event->event_id)->get(['pavilionID']))
            ->get(['pavilionID']);

        $pavilionCategories = space_categories::where('category_id', '!=', $id)
            ->where('category_event', $event->event_id)
            ->get(['category_id', 'category_name']);

        $bookedBooths = booked_pavilions::leftJoin('booths', 'booked_pavilions.pavilionID', '=', 'booths.boothID')
            ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->where('pavilions.pavilionCategory', $id)
            ->where('booked_pavilions.exhibition_year', $event->event_id)
            ->where('advice_note_id', '!=', Null)
            ->get('pavilions.pavilionID');

        return view('FrontEnd.Public_Pages.OnFairBookings.ListOfSpace', compact(
            'spaces',
            'spaceCategories',
            'category',
            'bookedPavilions',
            'bookedBooths',
            'pavilionCategories',
            'event'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        if ($request->user()) {
            return redirect()->route('booking.show', ['booking' => $id]);
        }

        $pavilion = pavilions::leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->where('pavilions.pavilionID', $id)
            ->first();
        if (!$pavilion) {
            abort(404, 'Pavilion not found.');
        }

        $event = events::where('event_status', 1)->where('visibility', 1)->first();
        $category = space_categories::where('category_id', $pavilion->pavilionCategory)->first();
        if (!$event || !$category || $category->category_event !== $event->event_id) {
            abort(404, 'This space is not available for the active event.');
        }

        $booths = booths::orderBy('boothNo', 'asc')
            ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->where('booths.bookingStatus', '!=', 'SUNSPENDED')
            ->where('pavilions.space_status', 'UNRESERVED')
            ->where('booths.pavilionID', $id)
            ->get([
                'booths.boothID',
                'pavilionName',
                'boothNo',
                'category_name',
                'boothSize',
                'booths.bookingStatus',
                'floor_plan',
                'category_name',
                'category_cost',
                'type_of_currency',
                'booth_category_id',
            ]);

        $number_of_booths = booths::leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->where('pavilions.pavilionID', $id)
            ->where('booths.bookingStatus', '!=', 'SUNSPENDED')
            ->count();

        $bookedBooths = booths::leftJoin('booked_pavilions', 'booths.boothID', '=', 'booked_pavilions.pavilionId')
            ->where('booths.pavilionID', $id)
            ->where('exhibition_year', $event->event_id)
            ->get(['boothID']);

        return view('FrontEnd.Public_Pages.OnFairBookings.AvailableStand', compact(
            'booths',
            'pavilion',
            'bookedBooths',
            'category',
            'event',
            'number_of_booths'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id) {}
}
