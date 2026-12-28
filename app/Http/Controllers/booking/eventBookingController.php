<?php

namespace App\Http\Controllers\booking;

use App\Http\Controllers\Controller;
use App\Models\booking\booked_pavilions;
use Illuminate\Http\Request;
use App\Models\settings\events;
use App\Models\space\space_categories;
use App\Models\space\pavilions;
use App\Support\BookingCategoryCatalog;
use App\Support\SpaceCategoryBookingAccess;
use Spatie\Permission\Models\Role;

class eventBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(){

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        if($request->user()->cannot('book-space'))
        {
            return back()->with('fail',permission_denied_message('book-space'));
        }
        $event = events::where('event_status', 1)->first();
        $event_id = optional($event)->event_id;
        $event_name = optional($event)->event_name;
        if ($event_id) {
            session(['liveEvent' => $event_id]);
        }
        $space_categories = BookingCategoryCatalog::forUser($request->user(), $event);
        $spaces=pavilions::get();
            return view('booking.space-category-booking',compact('space_categories','event','event_id','event_name','spaces'));

    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        try {
            if($request->user()->cannot('book-space'))
        {
            return back()->with('fail',permission_denied_message('book-space'));
        }
        $event = events::where('event_status', 1)->first();
        $spaceCategory = space_categories::find($id);
        if (!$event || !$spaceCategory || $spaceCategory->category_event !== $event->event_id) {
            return redirect()->route('booking.index')->with('fail', 'This space category is not available for the active event.');
        }
        if (!SpaceCategoryBookingAccess::canViewCategory($request->user(), $spaceCategory->categoryType)) {
            return redirect()->route('booking.index')->with('fail', SpaceCategoryBookingAccess::denyMessage($spaceCategory->categoryType));
        }
        session(['liveEvent' => $event->event_id]);

        $spaces=pavilions::leftJoin('space_categories','pavilions.pavilionCategory','=','space_categories.category_id')
        ->where('space_status','UNRESERVED')->orderBy('pavilionName','ASC')->distinct()
        ->where('pavilionCategory',$id)->get([
            'pavilionName','pavilions.pavilionID','pavilion_size','category_name','cost_one_msq','type_of_currency',
        'numberOfPartitions','pavilionDescription'
        ]);
        
        $bookedPavilions=pavilions::where('pavilionCategory',$id)
        ->whereIn('pavilionID',booked_pavilions::where('exhibition_year',$event->event_id)->get(['pavilionID']))->get(['pavilionID']);
        $pavilionCategories=space_categories::where('category_id','!=',$id)
        ->where('category_event',$event->event_id)->get(['category_id','category_name','categoryType'])
        ->filter(function ($category) use ($request) {
            return SpaceCategoryBookingAccess::canViewCategory($request->user(), $category->categoryType);
        })->values();

        $bookedBooths=booked_pavilions::leftJoin('booths','booked_pavilions.pavilionID','=','booths.boothID')
        ->leftJoin('pavilions','booths.pavilionID','=','pavilions.pavilionID')
        ->where('pavilions.pavilionCategory',$id)
        ->where('booked_pavilions.exhibition_year',$event->event_id)
        ->where('advice_note_id','!=',Null)
        ->get('pavilions.pavilionID');

        $canViewBookedSpaceDetails = (int) $request->user()->account_type === 1;
        $bookedSpaceDetails = collect();
        if ($canViewBookedSpaceDetails) {
            $bookedSpaceDetails = booked_pavilions::leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->leftJoin('advice_notes', 'booked_pavilions.advice_note_id', '=', 'advice_notes.advice_note_id')
                ->where('booked_pavilions.exhibition_year', $event->event_id)
                ->whereIn('booked_pavilions.pavilionID', $spaces->pluck('pavilionID'))
                ->get([
                    'booked_pavilions.pavilionID',
                    'companies.companyName',
                    'booked_pavilions.advice_note_id',
                    'advice_notes.advice_note_status',
                    'booked_pavilions.booking_status',
                ])
                ->keyBy('pavilionID');
        }

        return view('booking.space_list',compact('spaces','bookedPavilions','pavilionCategories','bookedBooths','bookedSpaceDetails','canViewBookedSpaceDetails','event','spaceCategory'));
        } catch (\Throwable $th) {
           return back()->with('fail',config('Messages.500').$th->getMessage());
        }

    }

}
