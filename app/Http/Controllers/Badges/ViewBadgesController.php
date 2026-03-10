<?php

namespace App\Http\Controllers\Badges;

use App\Http\Controllers\Controller;
use App\Models\advice_note\advice_notes;
use Illuminate\Http\Request;
use App\Models\ExhibitionBadges\CompanyMember;
use App\Models\companies;
use App\Models\ExhibitionBadges\BadgeGroup;
use App\Models\Notifications\BulkSms;
use App\Models\setting\DefaultSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class ViewBadgesController extends Controller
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
        if ($request->user()->cannot('View Badges List', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }

        $badges = CompanyMember::where('member_id', $request->badge_id)->get();

        $members = CompanyMember::get();
        $companies = companies::get();

        return view('Validations.BadgesValidations', compact('badges'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if ($request->user()->cannot('View Badges List', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }
        //

        $groups = BadgeGroup::orderBy('group_name', 'ASC')->get();
        $members = CompanyMember::leftJoin('companies', 'company_members.company_id', '=', 'companies.companyID')
            ->leftJoin('badge_groups', 'company_members.member_group', '=', 'badge_groups.group_id')
            ->get();
        $companies = companies::get();

        return view('Badges.badges_list', compact('groups', 'members', 'companies'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->user()->cannot('Print Exhibitor Badges', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }

        $PrintSessionId = Str::uuid(); // print session ID

        if ($request->badges == 'badges') {
            if ($request->badge_id == null) {
                return back()->with('fail', 'Please select atlease one badge to print!');
            } // check if checked
            foreach ($request->badge_id as $value) {
                CompanyMember::find($value)->update(['print_session_id' => $PrintSessionId]);
            }
            $badges = CompanyMember::orderBy('badge_status', 'ASC')->leftJoin('companies', 'company_members.company_id', '=', 'companies.companyID')
                ->leftJoin('badge_groups', 'company_members.member_group', '=', 'badge_groups.group_id')
                ->where('print_session_id', $PrintSessionId)->get();

            #------ SET BADGE AS PRINTED ------#
            $printed_badges = 0;
            foreach ($badges as $value) {
                $badge_id = $value->member_id;

                #*******SEND NOTIFICATION TO USER WHEN BADGE PRINTED*******#
                // $this->BadgePrintingNotification($badge_id);
                #******* END NOTIFICATION TO USER**************************#

                CompanyMember::find($badge_id)->update(['badge_status' => 'PRINTED']); // set badge as printed
                $printed_badges++;
            }

            if ($printed_badges == 0) {
                return back()->with('fail', 'No badges found for your search, please try search new badges again!');
            }
            #------END SET BADGE AS PRINTED ------#
        } else {
            $badges = CompanyMember::orderBy('badge_status', 'ASC')->leftJoin('companies', 'company_members.company_id', '=', 'companies.companyID')
                ->leftJoin('badge_groups', 'company_members.member_group', '=', 'badge_groups.group_id')
                ->where('member_id', $id)->get();

            #------ SET BADGE AS PRINTED ------#
            $printed_badges = 0;
            foreach ($badges as $value) {
                $badge_id = $value->member_id;
                #*******SEND NOTIFICATION TO USER WHEN BADGE PRINTED*******#
                if (DefaultSettings::first()->print_notification == 1) {
                    // $this->BadgePrintingNotification($badge_id); // methode for sending notification to customer
                }
                #******* END NOTIFICATION TO USER**************************#

                CompanyMember::find($badge_id)->update(['badge_status' => 'PRINTED']); // set badge as printed
                $printed_badges++;
            }
            if ($printed_badges == 0) {
                return back()->with('fail', 'No badges found for your search, please try search new badges again!');
            }
            #------END SET BADGE AS PRINTED ------#
        }
        # Types of Badges
        #1.DgPVC
        #2.PVC
        #3.DodomaBadge
        #4. 
        $badges = PDF::loadView('Badges.DgPVC', compact('badges'))->setPaper('A4', 'portrait');
        $badges->render();
        return $badges->stream("Exhibitor_Badges_" . date('d_m'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if ($request->user()->cannot('Validate Badges', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }

        // $badges=CompanyMember::leftJoin('companies')
        // ->where('member_id',$request->badge_id)->get();

        $badges = CompanyMember::leftJoin('companies', 'company_members.company_id', '=', 'companies.companyID')
            ->leftJoin('badge_groups', 'company_members.member_group', '=', 'badge_groups.group_id')
            ->leftJoin('events', 'company_members.event', '=', 'events.event_id')->where('event_status', 1)
            ->where('member_id', $request->badge_id)->get();

        $badge = CompanyMember::find($request->badge_id);
        if ($badge) {
            $company_id = $badge->company_id;
            $event = $badge->event;
        } else {
            $company_id = '';
            $event = '';
        }
        $invoice = advice_notes::where(['event' => $event, 'company_id' => $company_id, 'advice_note_status' => 'APPROVED'])->where('balance', '>', 0)->get();

        $balance = 0;
        foreach ($invoice as $key => $value) {
            $balance = $value->balance + $balance;
        }
        $id = $request->badge_id;
        return view('Validations.BadgesValidations', compact('badges', 'balance', 'id'));
    }



    #******************** BADGE PRINT NOTIFICATION *****************#
    function BadgePrintingNotification($badge_id)
    {
        if (config('global.APP_STATUS') == 1) {
            $badge = CompanyMember::where('badge_status', 'UNPRINTED')->where('member_id', $badge_id)->first();
            if ($badge && Str::length($badge->phone_number) == 12) {
                $sms_content = "Your badge is ready for collection!
Please visit TanTrade HQ to pick up your badge.
Download TanTrade App for more information.";
                $sent_on = date('Y-m-d');
                BulkSms::create([
                    'sms_id' => Str::uuid(),
                    'phone_number' => $badge->phone_number,
                    'sms_body' => $sms_content,
                    'sms_sent_on' => $sent_on,
                    'customer_name' => $badge->first_name . ' ' . $badge->last_name,
                ]);
            }
        }
    }
    #*************************** END BADGE PRINTING NOTIFICATION ****************#


    public function backPage(Request $request)
    {
        if ($request->user()->cannot('Print Exhibitor Badges', Role::class)) {
            return back()->with('fail', 'You do not have permission to perform this Action');
        }
        #BackPage
        #PVCBackPage
        $badges = PDF::loadView('Badges.PVCBackPage')->setPaper('A4', 'portrait');
        $badges->render();
        return $badges->stream("Exhibitor_Badges_" . date('d_m'));
    }
}
