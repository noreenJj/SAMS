<?php

namespace App\Http\Controllers\ePermit;

use App\Http\Controllers\Controller;
use App\Models\companies;
use App\Models\Companies\CompanyAdmin;
use App\Models\sectors;
use App\Models\setting\Country;
use App\Services\CompanyAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use App\Traits\ThirdPartIntergrationTraits;
use App\Traits\IntergrationTraits;
use App\Traits\TsrnSupplier;
use Illuminate\Support\Facades\Http;

class CompanyRegistrationController extends Controller
{
    use ThirdPartIntergrationTraits;
    use IntergrationTraits;
    use TsrnSupplier;


    public function myCompanyList(Request $request)
    {
        try {
            if ($request->user()->cannot('Company Registration')) {
                return back()->with('fail', config('Messages.401'));
            }
            $myCompanies = CompanyAdmin::leftJoin('companies', 'company_admins.companyId', '=', 'companies.companyID')
                ->where('adminId', Auth::user()->user_uuid)
                ->get([
                    'companyName',
                    'companies.companyId',
                    'companyEmail',
                    'companyPhone',
                    'status',
                    'registrationID'
                ]);

            return view('ePermit.MyCompanyList', compact('myCompanies'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    public function CompanyProfile(Request $request, $companyId)
    {
        try {

            if ($request->user()->cannot('Company Registration')) {
                return back()->with('fail', config('Messages.401'));
            }
            if ($request->TSRN) {
                $myCompany = companies::leftJoin('sectors', 'companies.companySector', '=', 'sectors.sectorID')
                    ->where('registrationID', $request->TSRN)->get();
                if (!companies::where('registrationID', $request->TSRN)->exists()) {
                    return back()->with('fail', config('Messages.404'));
                }
                session(['tinStatus' => companies::where('registrationID', $request->TSRN)->first()->tinStatus]);

                $exists = CompanyAdmin::where('companyId', companies::where('registrationID', $request->TSRN)->first()->companyID)
                    ->where('adminId', Auth::user()->user_uuid)->first();
                if (!$exists && Auth::user()->account_type == 2) {
                    CompanyAdmin::create([
                        'referenceId' => Str::uuid(),
                        'adminId' => Auth::user()->user_uuid,
                        'companyId' => companies::where('registrationID', $request->TSRN)->first()->companyID
                    ]);
                }
            } elseif ($request->TIN) {
                if ($request->user()->cannot('Company Registration')) {
                    return back()->with('fail', config('Messages.401'));
                }
                $countries = Country::get(['country_name', 'country_short_code']);
                $sectors = sectors::get(['sectorID', 'sectorName']);
                $myCompany = [];
                return view('company.company-registration', compact('sectors', 'countries', 'myCompany'));
            } elseif ($companyId == date('dmd')) {
                return back()->with('fail', 'Please, Enter the required number to proceed!');
            } else {
                $companyID = companies::where('registrationID', $companyId)->value('companyID');
                if ($companyID && !CompanyAccess::allows($request->user(), $companyID)) {
                    return CompanyAccess::refuse();
                }
                session(['tinStatus' => companies::where('registrationID', $companyId)->first()->tinStatus]);
                $myCompany = companies::leftJoin('sectors', 'companies.companySector', '=', 'sectors.sectorID')
                    ->where('registrationID', $companyId)->get();
            }
            $sectors = sectors::get(['sectorID', 'sectorName']);
            $countries = Country::orderByRaw("CASE WHEN country_name = 'Tanzania' THEN 0 ELSE 1 END")->get(['country_name', 'country_short_code']);
            return view('ePermit.CompanyProfile', compact('myCompany', 'countries', 'sectors'));
        } catch (\Throwable $th) {
            return back()->with('fail', 'submited Number is incorect, please provide correct Number to proceed!');
        }
    }

    public function registerCompany(Request $request)
    {

        try {
            if ($request->user()->cannot('Company Registration')) {
                return back()->with('fail', config('Messages.401'));
            }
            $validator = Validator::make($request->all(), [
                'TIN' => 'nullable',
                'company_email' => 'required|email',
                'company_name' => 'required',
                'company_phone' => 'required|min:12|numeric',
                'company_address' => 'required',
                'originality' => 'required',
                'hasOtherCompanies' => 'required|in:YES,NO',
            ]);
            if ($validator->fails()) {
                return back()->with('fail', implode(',', $validator->getMessageBag()->all()));
            }
            $company = companies::where('registrationID', $request->TSRN)->first();

            if ($company && !CompanyAccess::allows($request->user(), $company->companyID)) {
                return CompanyAccess::refuse();
            }
            if ($company) {
                # ------ Register as My Company ------ #
                $admin = CompanyAdmin::where('companyId', $company->companyID)->where('adminId', Auth::user()->user_uuid)->first();
                if (!$admin && Auth::user()->account_type == 2) {
                    CompanyAdmin::create([
                        'referenceId' => Str::uuid(),
                        'adminId' => Auth::user()->user_uuid,
                        'companyId' => $company->companyID
                    ]);
                }
                # ----- End Registration -------- #

                $logoName = $company->companyLogo;
                if ($request->companyLogo) {
                    $validator = Validator::make($request->all(), [
                        'companyLogo' => 'file|mimes:png,jpg,pdf,jpeg'
                    ]);
                    if ($validator->fails()) {
                        return back()->with('fail', implode(',', $validator->getMessageBag()->all()));
                    }
                    $logoName = str_replace(' ', '', $request->company_name) . date('sihdmY') . '.' . $request->companyLogo->extension();
                    File::delete(public_path('profile_images/') . $company->companyLogo);
                    $request->companyLogo->move(public_path('profile_images'), $logoName); // Delete Existing File
                }
                $company->update([
                    'companyName' => $request->company_name,
                    'companyEmail' => $request->company_email,
                    'companyPhone' => $request->company_phone,
                    'companySector' => $request->company_sector,
                    'companyCategory' => $request->company_category,
                    'companyLocation' => $request->companyLocation,
                    'isAcceptedTerms' => 1,
                    'companyLogo' => $logoName,
                    'website' => $request->website,
                    'personalName' => $request->personalName,
                    'personalEmail' => $request->personalEmail,
                    'personalPhone' => $request->personalPhone,
                    'personalTitle' => $request->personalTitle,
                    'companyAddress' => $request->company_address,
                    'registrationNo' => $request->registrationNo,
                    'tinNo' => $request->TIN,
                    'status' => 1,
                    'referenceModule' => 3,
                    'originality' => $request->originality,
                    'hasOtherCompanies' => $request->hasOtherCompanies == 'YES' ? true : false,
                    'lastUpdatedOn' => date('Y')
                ]);
                session(['companyId' => $company->companyID]);

                return redirect()->route('companies.index')->with('success', config('Messages.200'));
            }
            # ---- If company Exist -----#
            // Checking by Name or Email to avoid Duplicates
            $companyName = companies::where('companyName', $request->company_name)->orWhere('companyEmail', $request->company_email)->first();
            if ($request->TIN && !$companyName) {
                $companyName = companies::where('tinNo', $request->TIN)->first();
            }

            // Someone else's company: never take it over or overwrite its details.
            if ($companyName && !CompanyAccess::allows($request->user(), $companyName->companyID)) {
                return back()->withInput()->with('fail', 'A company with this name, email or TIN is already registered. If it is yours, add it with its TSRN, or contact TanTrade for help.');
            }

            if ($companyName) {
                $admin = CompanyAdmin::where('companyId', $companyName->companyID)->where('adminId', Auth::user()->user_uuid)->first();
                if (!$admin && Auth::user()->account_type == 2) {
                    CompanyAdmin::create([
                        'referenceId' => Str::uuid(),
                        'adminId' => Auth::user()->user_uuid,
                        'companyId' => $companyName->companyID
                    ]);
                }
                // Update existing company with new details
                $logoName = $companyName->companyLogo;
                if ($request->companyLogo) {
                    $validator = Validator::make($request->all(), [
                        'companyLogo' => 'file|mimes:png,jpg,pdf,jpeg'
                    ]);
                    if ($validator->fails()) {
                        return back()->with('fail', implode(',', $validator->getMessageBag()->all()));
                    }
                    $logoName = str_replace(' ', '', $request->company_name) . date('sihdmY') . '.' . $request->companyLogo->extension();
                    File::delete(public_path('profile_images/') . $companyName->companyLogo);
                    $request->companyLogo->move(public_path('profile_images'), $logoName); // Delete Existing File
                }
                $companyName->update([
                    'companyName' => $request->company_name,
                    'companyEmail' => $request->company_email,
                    'companyPhone' => $request->company_phone,
                    'companySector' => $request->company_sector,
                    'companyCategory' => $request->company_category,
                    'companyLocation' => $request->companyLocation,
                    'isAcceptedTerms' => 1,
                    'companyLogo' => $logoName,
                    'website' => $request->website,
                    'personalName' => $request->personalName,
                    'personalEmail' => $request->personalEmail,
                    'personalPhone' => $request->personalPhone,
                    'personalTitle' => $request->personalTitle,
                    'companyAddress' => $request->company_address,
                    'registrationNo' => $request->registrationNo,
                    'tinNo' => $request->TIN,
                    'status' => 1,
                    'referenceModule' => 3,
                    'originality' => $request->originality,
                    'hasOtherCompanies' => $request->hasOtherCompanies == 'YES' ? true : false,
                    'lastUpdatedOn' => date('Y')
                ]);
                session(['companyId' => $companyName->companyID]);
                return redirect()->route('companies.index')->with('success', config('Messages.200'));
            }

            #------- END ------#
            $TSRN = $this->getTsrn();
            $companyId = Str::uuid();
            $logoName = Null;
            if ($request->companyLogo) {
                $logoName = str_replace(' ', '', $request->company_name) . date('sihdmY') . '.' . $request->companyLogo->extension();
                $request->companyLogo->move(public_path('profile_images'), $logoName);
            }
            companies::create([
                'companyID' => $companyId,
                'registrationID' => $TSRN,
                'companyName' => $request->company_name,
                'companyEmail' => $request->company_email,
                'companyPhone' => $request->company_phone,
                'companySector' => $request->company_sector,
                'companyCategory' => $request->company_category,
                'companyLocation' => $request->companyLocation,
                'isAcceptedTerms' => 1,
                'companyLogo' => $logoName,
                'status' => 1,
                'website' => $request->website,
                'personalName' => $request->personalName,
                'personalEmail' => $request->personalEmail,
                'personalPhone' => $request->personalPhone,
                'personalTitle' => $request->personalTitle,
                'companyAddress' => $request->company_address,
                'registrationNo' => $request->registrationNo,
                'tinNo' => $request->TIN,
                'lastUpdatedOn' => date('Y'),
                'referenceModule' => 3,
                'originality' => $request->originality,
                'hasOtherCompanies' => $request->hasOtherCompanies == 'YES' ? true : false,
            ]);
            session(['TSRN' => $TSRN]);
            $admin = CompanyAdmin::where('companyId', $companyId)->where('adminId', Auth::user()->user_uuid)->first();
            if (!$admin && Auth::user()->account_type == 2) {
                CompanyAdmin::create([
                    'referenceId' => Str::uuid(),
                    'adminId' => Auth::user()->user_uuid,
                    'companyId' => $companyId
                ]);
            }
            return redirect()->route('companies.index')->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }



    public function UpdateCompanyFromTRA(Request $request)
    {
        try {
            $company = companies::where('tinNo', $request->TIN)->where('status', 1)->first();
            if (!CompanyAccess::allows($request->user(), optional($company)->companyID)) {
                return CompanyAccess::refuse();
            }
            $response = Http::withToken(env('MARKET_INFO_TOKEN'))->post(env('MARKET_INFO_BASE_URL') . 'tra_info', [
                'tinNo' => $request->TIN,
                'TSRN' => $company->registrationID,
            ]);
            foreach ($response['data'] as  $value) {
                $company = companies::where('tinNo', $request->TIN)
                    ->where('status', 1)->first();
                $company->update([
                    'companyName' => $value['traderName'],
                    'companyAddress' => $value['traderAddress'] . ', ' . $value['traderStreet'],
                    'tinNo' => $value['TIN'],
                    'tinStatus' => 'VERIFIED',
                    'registrationNo' => $value['BRN'],
                    'companyCategory' => $value['businessType'],
                    'brnStatus' => 'VERIFIED'
                ]);
            }
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }
}
