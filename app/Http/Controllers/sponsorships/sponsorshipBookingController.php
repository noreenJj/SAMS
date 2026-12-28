<?php

namespace App\Http\Controllers\sponsorships;

use App\Http\Controllers\Controller;
use App\Models\booking\booked_sponsorship_packages;
use App\Models\companies;
use App\Models\sponsorships\sponsorship_package_contents;
use App\Models\sponsorships\sponsorship_packages;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\sponsorships\PackageGroup;
use App\Models\settings\events;
use Spatie\Permission\Models\Role;

class sponsorshipBookingController extends Controller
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
        try {
            if ($request->user()->cannot('book-sponsorship')) {
                return back()->with('fail', permission_denied_message('book-sponsorship'));
            }
            //
            $companies = companies::orderBy('companyName', 'ASC')->get(['companyID', 'companyName']);
            $contents = sponsorship_package_contents::get();
            $packages = sponsorship_packages::orderBy('package_name', 'ASC')->where('packageStatus', 1)
                ->get(['package_name', 'package_id', 'type_of_currency', 'package_amount']);

            $packageGroups = $this->packageGroupsForBooking();
            $event = events::where('event_status', 1)->first();
            $booked_package = booked_sponsorship_packages::leftJoin('sponsorship_packages', 'booked_sponsorship_packages.package_id', '=', 'sponsorship_packages.package_id')
                ->leftJoin('companies', 'booked_sponsorship_packages.customer_id', '=', 'companies.companyID')
                ->where('approved_by', Auth::user()->user_uuid)->get()->where('advice_note_id', Null);

            return view('sponsorship.book-sponsorship-package', compact('companies', 'packages', 'contents', 'booked_package', 'packageGroups', 'event'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('book-sponsorship-package')) {
            return back()->with('fail', permission_denied_message('book-sponsorship-package'));
        }

        // add data to sponsorship booking table
        if ($request->booking) {

            $request->validate([
                'customer_name' => 'required',
                'package_name' => 'required',
            ]);

            $package = sponsorship_packages::find($request->package_name);

            if ($this->checkValidity() == 1) {
                return back()->with('fail', 'There is another booking, Kindly complete it or cancel it to proceed!');
            }
            try {
                booked_sponsorship_packages::create([
                    'booking_id' => Str::uuid(),
                    'customer_id' => $request->customer_name,
                    'package_id' => $request->package_name,
                    'exhibition_year' => session('liveEvent'),
                    'approved_by' => Auth::user()->user_uuid,
                    'customer_amount' => $package->package_amount,
                ]);
                return back()->with('success', 'Package booked successfully!');
            } catch (\Throwable $th) {
                //throw $th;
                return back()->with('fail', 'Something went wrong!') . $th->getMessage();
            }
        }

        //end

    }

    public function edit(Request $request, $id)
    {
        try {
            if ($request->user()->cannot('book-sponsorship')) {
                return back()->with('fail', permission_denied_message('book-sponsorship'));
            }
            //
            $packages = sponsorship_packages::orderBy('package_name', 'ASC')
                ->where('packageStatus', 'PUBLISHED')->where('packageGroup', $id)
                ->get(['package_name', 'package_id', 'type_of_currency', 'package_amount']);
            $booked_package = booked_sponsorship_packages::leftJoin('sponsorship_packages', 'booked_sponsorship_packages.package_id', '=', 'sponsorship_packages.package_id')
                ->leftJoin('companies', 'booked_sponsorship_packages.customer_id', '=', 'companies.companyID')
                ->where('approved_by', Auth::user()->user_uuid)
                ->where('advice_note_id', Null)->get();
            $packageGroup = PackageGroup::where('packageGroupId', $id)->first();
            $event = events::where('event_status', 1)->first();
            if ($packageGroup) {
                $packageGroup->benefitLines = $this->benefitLines($packageGroup->packageGroupDescription);
            }
                
            $contents = booked_sponsorship_packages::leftJoin('sponsorship_package_contents', 'booked_sponsorship_packages.package_id', '=', 'sponsorship_package_contents.package_id')
            ->where('approved_by',Auth::user()->user_uuid)
            ->where('advice_note_id',Null)    
            ->get(['content_description']);
        $packageBenefits=array();
        foreach ($contents as  $value) {
            array_push($packageBenefits,$value->content_description);
        }
        $packageBenefits=implode(', ',$packageBenefits);
            return view('sponsorship.BookSponsorshipPackages', compact('packages', 'booked_package','packageBenefits', 'packageGroup', 'event'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->user()->cannot('view-sponsorship-packages')) {
            return back()->with('fail', permission_denied_message('view-sponsorship-packages'));
        }

        session(['event_id' => $id]); // save event id session.
        $companies = companies::orderBy('companyName', 'ASC')->get(['companyID', 'companyName']);
        $contents = sponsorship_package_contents::get();
        $packages = sponsorship_packages::orderBy('package_name', 'ASC')->get(['package_name', 'package_id', 'from_amount', 'to_amount', 'type_of_currency']);
        $booked_package = booked_sponsorship_packages::leftJoin('sponsorship_packages', 'booked_sponsorship_packages.package_id', '=', 'sponsorship_packages.package_id')
            ->leftJoin('companies', 'booked_sponsorship_packages.customer_id', '=', 'companies.companyID')->get()->where('advice_note_id', Null);



        $packageGroups = $this->packageGroupsForBooking();
        $event = events::where('event_status', 1)->first();

        return view('sponsorship.book-sponsorship-package', compact('companies', 'packages', 'contents', 'booked_package', 'packageGroups', 'event'));
    }

    private function packageGroupsForBooking()
    {
        $packageCounts = sponsorship_packages::where('packageStatus', 'PUBLISHED')
            ->whereNotNull('packageGroup')
            ->selectRaw('packageGroup, COUNT(*) as total')
            ->groupBy('packageGroup')
            ->pluck('total', 'packageGroup');

        return PackageGroup::get()
            ->sortByDesc(function ($group) {
                if (preg_match('/(\d+)/', (string) $group->packageGroupName, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->values()
            ->map(function ($group) use ($packageCounts) {
                $group->publishedPackageCount = (int) ($packageCounts[$group->packageGroupId] ?? 0);
                $group->benefitLines = $this->benefitLines($group->packageGroupDescription);

                return $group;
            });
    }

    private function benefitLines($description)
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $description))
            ->map(function ($line) {
                return trim($line, " \t,");
            })
            ->filter()
            ->values();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        if ($request->user()->cannot('delete-sponsorship-packages')) {
            return back()->with('fail', permission_denied_message('delete-sponsorship-packages'));
        }
        //
        $sponsor = booked_sponsorship_packages::find($id);
        if ($sponsor->delete()) {
            return back()->with('success', 'Package Deleted Successfully!');
        }
    }



    public function checkValidity()
    {
        // check if their is any booking of different company
        $booked_package = booked_sponsorship_packages::leftJoin('sponsorship_packages', 'booked_sponsorship_packages.package_id', '=', 'sponsorship_packages.package_id')
            ->leftJoin('companies', 'booked_sponsorship_packages.customer_id', '=', 'companies.companyID')
            ->where('approved_by', Auth::user()->user_uuid)
            ->where('advice_note_id', Null)->first();
        if ($booked_package) {
            return 1;
        } else {
            return 0;
        }
    }
}
