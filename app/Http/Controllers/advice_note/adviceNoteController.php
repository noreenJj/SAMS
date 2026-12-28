<?php

namespace App\Http\Controllers\advice_note;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\advice_note\advice_notes;
use App\Models\advice_note\canceled_advice_notes;
use App\Models\advice_note\particulars;
use Illuminate\Support\Facades\DB;
use App\Models\booking\booked_sponsorship_packages;
use App\Traits\NotificationTrait;
use App\Traits\ExhibitorTrait;
use App\Traits\InvoiceTrait;
use App\Traits\BillingTrait;
use App\Models\companies;
use App\Models\exhibition\exhibitors;
use App\Models\Information\Comment;
use App\Models\setting\BankAccount;
use App\Models\setting\DefaultSettings;
use App\Models\setting\ExchangeRate;
use App\Models\sponsorships\sponsorship_packages;
use App\Traits\IntergrationTraits;
use App\Traits\BadgesTraits;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use App\Traits\AutomaticActionTraits;

// use Illuminate\Database\Eloquent\Model;

class adviceNoteController extends Controller
{
    use ExhibitorTrait;
    use NotificationTrait;
    use InvoiceTrait;
    use BillingTrait;
    use IntergrationTraits;
    use BadgesTraits;
    use AutomaticActionTraits;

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
        #---------------------------------- INTERNAL USERS--------------------------#
        if (Auth::user()->account_type == 1) {
            if ($request->user()->cannot('view-advice-note')) {
                return back()->with('fail', permission_denied_message('view-advice-note'));
            }

            $advice_note = advice_notes::orderBy('advice_note_created_at', 'DESC')
                ->leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
                ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
                ->where('advice_note_status', '!=', 'CANCELED')->limit(config('global.DATA_LIMIT'))
                ->paginate(config('global.DATA_LIMIT'), [
                    'company_id',
                    'advice_notes.advice_note_id',
                    'companyName',
                    'advice_note_deadline',
                    'invoice_type',
                    'advice_note_status',
                    'advice_note_description',
                    'advice_note_created_at',
                    'registrationID',
                    'companyLocation',
                    'companyPhone',
                    'control_number',
                    'balance',
                    'total_amount',
                    'currency',
                    'amount_paid',
                    'payment_mode',
                    'sp_invoice_no'
                ]);
        }
        #----------------------------END INTERNAL USERS-----------------------------------#

        #------------------------- EXTERNAL USERS----------------------------#
        elseif (Auth::user()->account_type == 2) {
            if ($request->user()->cannot('view-advice-note')) {
                return back()->with('fail', permission_denied_message('view-advice-note'));
            }
            //CURRENT EVENT INVOICES
            $advice_note = advice_notes::orderBy('advice_note_created_at', 'DESC')
                ->leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
                ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
                ->leftJoin('company_admins', 'advice_notes.company_id', '=', 'company_admins.companyId')
                ->where('company_admins.adminId', Auth::user()->user_uuid)
                ->where('advice_note_status', '!=', 'CANCELED')->limit(config('global.DATA_LIMIT'))
                ->paginate(config('global.DATA_LIMIT'), [
                    'company_id',
                    'advice_notes.advice_note_id',
                    'companyName',
                    'advice_note_deadline',
                    'invoice_type',
                    'advice_note_status',
                    'advice_note_description',
                    'advice_note_created_at',
                    'registrationID',
                    'companyLocation',
                    'companyPhone',
                    'control_number',
                    'balance',
                    'total_amount',
                    'currency',
                    'amount_paid',
                    'payment_mode',
                    'sp_invoice_no'
                ]);
        }
        #----------------------------------- END EXTERNAL USERS------------------------#
        return view('advice_note.on-fair-advice-notes', compact('advice_note')); // return on fair advice note with data
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        #---------------------------------- INTERNAL USERS--------------------------#
        if (Auth::user()->account_type == 1) {
            if ($request->user()->cannot('view-advice-note')) {
                return back()->with('fail', permission_denied_message('view-advice-note'));
            }

            $advice_note = advice_notes::orderBy('advice_note_created_at', 'DESC')
                ->leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
                ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
                ->where('advice_note_status', '!=', 'CANCELED')->limit(config('global.DATA_LIMIT'))
                ->paginate(config('global.DATA_LIMIT'), [
                    'company_id',
                    'advice_notes.advice_note_id',
                    'companyName',
                    'advice_note_deadline',
                    'invoice_type',
                    'advice_note_status',
                    'advice_note_description',
                    'advice_note_created_at',
                    'registrationID',
                    'companyLocation',
                    'companyPhone',
                    'control_number',
                    'balance',
                    'total_amount',
                    'currency',
                    'amount_paid',
                    'payment_mode',
                    'sp_invoice_no'
                ]);
        }
        #----------------------------END INTERNAL USERS-----------------------------------#

        #------------------------- EXTERNAL USERS----------------------------#
        elseif (Auth::user()->account_type == 2) {
            if ($request->user()->cannot('view-advice-note')) {
                return back()->with('fail', permission_denied_message('view-advice-note'));
            }
            // CURRENT EVENT INVOICES
            $advice_note = advice_notes::orderBy('advice_note_created_at', 'DESC')
                ->leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
                ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
                ->leftJoin('company_admins', 'advice_notes.company_id', '=', 'company_admins.companyId')
                ->where('company_admins.adminId', Auth::user()->user_uuid)
                ->where('advice_note_status', '!=', 'CANCELED')->limit(config('global.DATA_LIMIT'))
                ->paginate(config('global.DATA_LIMIT'), [
                    'company_id',
                    'advice_notes.advice_note_id',
                    'companyName',
                    'advice_note_deadline',
                    'invoice_type',
                    'advice_note_status',
                    'advice_note_description',
                    'advice_note_created_at',
                    'registrationID',
                    'companyLocation',
                    'companyPhone',
                    'control_number',
                    'balance',
                    'total_amount',
                    'currency',
                    'amount_paid',
                    'payment_mode',
                    'sp_invoice_no'
                ]);
        }

        #----------------------------------- END EXTERNAL USERS------------------------#
        return view('advice_note.on-fair-advice-notes', compact('advice_note')); // return on fair advice note with data
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        if ($request->user()->cannot('create-advice-note')) {
            return back()->with('fail', permission_denied_message('create-advice-note'));
        }
        $request->validate([
            'company_id' => 'required',
        ]);
        try {
            #----- DEADLINE ------#
            $today = Carbon::now();
            $newDate = $today->addDays(config('global.INVOICE_DUE_DAYS'));
            $defaultDeadline = $newDate->toDateString(); // Format: YYYY-MM-DD  
            #----- END--- DEADLINE---#

            $event_id = session('liveEvent');
            $user_id = Auth::user()->user_uuid;
            $company_id = $request->company_id; // company ID
            # ------ CHECKING CUSTOMER REGISTRATION ---- #
            
           
            if (env('APP_STATUS') == 1) {
                $companies = companies::where('companyID', $company_id)
                    ->where('sp_customer_no', Null)->first();
                if ($companies) {
                    $firstName = $companies->companyName;
                    $phone_number = $companies->companyPhone;
                    $email = $companies->companyEmail;
                    if (empty($phone_number || empty($email))) {
                        return back()->with('fail', 'Company lacks phone  number  email, please update it to proceed!');
                    }
                    if (substr($phone_number, 0, 3) !== '255') {
                        $phone_number = '255000000000';
                    }
                    if (strlen($phone_number) === 13) {
                        $phone_number = substr($phone_number, 1);
                    }
                    if (!$this->customer_registration_api($company_id, $firstName, $phone_number, $email)) {
                        return back()->with('fail', 'Failed to Register Company to Billing system');
                    }
                }
            }
            # ------- CHECKING CUSTOMER REGISTRATION -----#

            # ------generate advice note  for customer Booking.-----#
            if ($request->advice_note) {
                $vat = $request->vat;
                $adviceNote = "INV-" . random_int(5000, 9999) . "-" . random_int(1000, 4999) . "-00" . date('y'); //advice note id created here
                advice_notes::create([
                    'advice_note_id' => $adviceNote,
                    'user_id' => Auth::user()->user_uuid,
                    'company_id' => $request->company_id,
                    'advice_note_status' => 'UNDER_REVIEW', // advice note status
                    'event' => $event_id,
                    'advice_note_deadline' => $defaultDeadline,
                    'vat' => $vat,
                    'change_currency' => $request->currencyRequested ?? 'TZS',
                    'advice_note_description' => $request->advice_note_description
                ]);

                // for sponsorship Packages
                $booked = booked_sponsorship_packages::where('advice_note_id', Null)->where('approved_by', Auth::user()->user_uuid)->first();
                if ($booked) {
                    $packageCurrency=sponsorship_packages::find($booked->package_id)->type_of_currency;
                    advice_notes::find($adviceNote)->update([
                        'invoice_type' => 'SPONSORSHIP',
                        'currency'=>$packageCurrency,
                        'change_currency'=>$packageCurrency,
                    ]);
                    $booked->update(['advice_note_id' => $adviceNote]);
                }
                // End

                //if advice note generated update booths with invoice ID.
                DB::update("update service_charges set advice_note_id='$adviceNote' where company_id ='$request->company_id' and advice_note_id is null and user_id='$user_id'");
                DB::update("update booked_pavilions set advice_note_id='$adviceNote' where companyID ='$request->company_id' and advice_note_id is null and userID='$user_id'");
                $company_id = $request->company_id;

                #------MAKE CUSTOMER AS NEW EXHIBITOR-----#
                $participationId = $this->RegisterCompanyAsExhibitor($company_id, $event_id); // register this company as exhibitor
                if ($participationId != '0') {
                    $exhibitor = exhibitors::find($participationId);
                    $exhibitor->update([
                        'exhibitionSpace' => $request->exhibitionSpace,
                        'exhibitedProducts' => $request->exhibitedProducts,
                        'makeSales' => $request->makeSales
                    ]);
                }

                #END EXHIBITORS#
                $id = $adviceNote;
                $this->CreateParticulars($id); // this methode help to add particulars to particular table
                $this->CreateBill($id); // create bill for this particulars with specified Advice note ID
                DB::commit();

                return redirect()->route('adviceNotes.show', ['adviceNote' => $id])->with('success', 'Invoice generated successfully!');
            }
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('booking.index')->with('fail', config('Messages.500') . $th->getMessage());
        }
    }

    public function applyWithholding(Request $request, $id)
    {
        if ($request->user()->cannot('view-advice-note')) {
            abort(403, permission_denied_message('view-advice-note'));
        }
        if ($request->user()->cannot('apply-withholding-tax')) {
            abort(403, permission_denied_message('apply-withholding-tax'));
        }

        $input = $request->validate([
            'mode' => 'required|in:amount,percent',
            'value' => ['required', 'numeric', 'regex:/^\d{1,13}(\.\d{1,2})?$/'],
        ]);

        return DB::transaction(function () use ($id, $input) {
            $note = advice_notes::lockForUpdate()->findOrFail($id);
            if (!$note->canAdjustWithholding()) {
                return back()->withErrors(['value' => 'This invoice is no longer eligible for VAT withholding.']);
            }

            // Integer cents and basis points keep the preview and stored amount consistent.
            $vat = (int) round($note->total_vat_amount * 100);
            $value = (int) round($input['value'] * 100);
            $percent = $input['mode'] === 'percent';
            if ($value > ($percent ? 10000 : $vat)) {
                return back()->withErrors(['value' => 'Withholding cannot exceed 100% of invoice VAT.']);
            }

            $amount = $percent ? intdiv($vat * $value + 5000, 10000) : $value;
            $gross = (int) round(($note->total_amount + $note->with_holding_tax) * 100);
            $note->update([
                'with_holding_tax' => $amount / 100,
                'total_amount' => ($gross - $amount) / 100,
                'balance' => ($gross - $amount) / 100,
            ]);

            return back()->with('success', 'Invoice withholding tax updated.');
        });
    }

    public function show(Request $request, $id)
    {
        if ($request->user()->cannot('view-advice-note')) {
            return back()->with('fail', permission_denied_message('view-advice-note'));
        }
        //advice note details
        $adviceNotes = advice_notes::leftJoin('companies', 'companies.companyID', '=', 'advice_notes.company_id')
            ->leftJoin('users', 'advice_notes.user_id', '=', 'users.user_uuid')
            ->leftJoin('roles', 'users.role', '=', 'roles.id')
            ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
            ->where('advice_notes.advice_note_id', $id)
            ->get([
                'advice_notes.advice_note_id',
                'companyName',
                'advice_note_created_at',
                'companyAddress',
                'companyLocation',
                'companyPhone',
                'personalPhone',
                'first_name',
                'last_name',
                'companyEmail',
                'roles.name',
                'advice_note_deadline',
                'advice_note_description',
                'tinNo',
                'users.user_signature',
                'registrationNo',
                'advice_note_status',
                'advice_notes.updated_at', 'advice_notes.approved_at', 'advice_notes.total_vat_amount', 'advice_notes.with_holding_tax',
                'event_name',
                'event_descriptions',
                'vat',
                'total_amount',
                'currency',
                'advice_notes.control_number',
                'rejection_comment',
                'total_amount',
                'account_type',
                'discount',
                'discount_reasons',
                'discount_attachment',
                'initially_assessed_by',
                'finally_assessed_by',
                'rejection_reasons',
                'balance',
                'amount_paid',
                'change_currency',
                'new_deadline',
                'sp_invoice_no',
                'registrationID',
                'discountAmount'
            ]);
        //end

        foreach ($adviceNotes as $key) {
            #----- CREATE BILL FOR INVOICE WITH NO BILL ----#
            if ($key->total_amount == Null) {
                $this->CreateBill($id);
                $key->fill(advice_notes::findOrFail($id)->only(['total_amount', 'balance', 'currency', 'total_vat_amount']));
            }
            #----- END CREATE BILL FOR INVOICE WITH NO BILL ----#
        }

        // Item  booked
        $particulars = advice_notes::leftJoin('particulars', 'advice_notes.advice_note_id', '=', 'particulars.advice_note_id')
            ->leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
            ->where('advice_notes.advice_note_id', $id)
            ->get(
                [
                    'particulars.advice_note_id',
                    'companyName',
                    'particular_name',
                    'cost_for_one_particular',
                    'particular_quantity',
                    'type_of_currency',
                    'particular_category',
                    'particular_description',
                    'particular_type',
                ]
            ); // end
        $exhibitor = exhibitors::leftJoin('advice_notes', 'exhibitors.exhibitor_id', '=', 'advice_notes.company_id')
            ->where('exhibitor_event', session('liveEvent'))->where('advice_notes.advice_note_id', $id)->first();
        $transfer = BankAccount::where('bankAccountStatus','ACTIVE')->inRandomOrder()->get(['account_number', 'account_name', 'swift_code', 'account_currency', 'bank_name','bankAccountStatus']);
        $rate = ExchangeRate::where('currencyCode', 'USD')->first()->SELLING ?? 2700;
        return view('advice_note.printable-advice-note', compact(
            'adviceNotes',
            'particulars',
            'transfer',
            'rate',
            'exhibitor'
        )); // return invoice details


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        if ($request->user()->cannot('mapp-invoices')) {
            return back()->with('fail', permission_denied_message('mapp-invoices'));
        }
        try {
            advice_notes::find($id)->update([
                'sp_invoice_no' => $request->sp_invoice_no,
                'control_number' => $request->control_number,
            ]);
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500').$th->getMessage());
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
        try {
            #******************** CHANGE CURRENCY ****************#
            if ($request->change_currency == 1) {
                advice_notes::find($id)->update(['change_currency' => 1]);
                return back()->with('success', 'Currency change requested successfully!');
            } elseif ($request->change_currency == 2) {
                advice_notes::find($id)->update(['change_currency' => 0]);
                return back()->with('success', 'Currency change requested successfully!');
            }
            #******************** CHNAGE CURRENCY ****************#

            #----- APPROVE INVOICE -----#
            if ($request->source == 1) {
                if ($request->user()->cannot('request-controlnumber')) {
                    return back()->with('fail', permission_denied_message('request-controlnumber'));
                }
                DB::transaction(function () use ($request, $id) {
                    $note = advice_notes::lockForUpdate()->findOrFail($id);
                    if ($note->sp_invoice_no || $note->control_number || $note->approved_at) {
                        throw new \RuntimeException('A control number has already been requested.');
                    }
                    #------- CHANGING CURRENCY ------#
                    $rate = DefaultSettings::first()->exchangeRate ?? 2700;
                    if ($request->currency == 'TZS' && $note->currency == 'USD') {
                        $particulars = particulars::where('advice_note_id', $id)->get();
                        foreach ($particulars as $value) {
                            $newAmount = $value->cost_for_one_particular * $rate;
                            particulars::find($value->particular_id)->update(['cost_for_one_particular' => $newAmount, 'type_of_currency' => 'TZS']);
                        }
                        advice_notes::find($id)->update([
                            'exchange_rate' => $rate,
                            'with_holding_tax' => round($note->with_holding_tax * $rate, 2),
                            'change_currency' => 1,
                        ]);
                        $this->CreateBill($id); // Reload Bill Creation
                    }
                    #------- CHANGING CURRENCY ------#
                    $this->GenerateInvoice($id); // Request Control number
                    advice_notes::find($id)->update([
                        'advice_note_status' => 'APPROVED',
                        'payment_mode' => 1,
                        'exchange_rate'=> $rate,
                        'approved_at' => date('Y-m-d H:i:s'),
                    ]);
                });
                $this->AllocateBages($id); // allocate badges to exhibitors
                return back()->with('success', config('Messages.200'));
            }
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500').$th->getMessage());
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

        try {
            if ($request->user()->cannot('cancel-invoices')) {
                return back()->with('fail', permission_denied_message('cancel-invoices'));
            }
            if (empty($request->reasons)) {
                return back()->with('fail', 'Please, give reasons why do you cancel this Advice Note');
            }
            $value = advice_notes::leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
                ->where('advice_note_id', $id)->first(); // get bill relating to invoice id
            $customer_no = $value->sp_customer_no;
            $invoice_no = $value->sp_invoice_no;
            $canceledby = Auth::user()->first_name . " " . Auth::user()->last_name;
            $reference = $id;
            $reasons = $request->reasons;
            $data = array('customer_no' => $customer_no, 'invoice_no' => $invoice_no, 'reference' => $reference, 'cancelledby' => $canceledby, 'reason' => $reasons); // data array
            #************ NO CONTROL NUMBER*********#
            if ($value->control_number == Null) {
                $this->ClearBadgeAllocated($id); // remove badges from Allocation Table
                $this->RemoveAdviceNoteFromList($id);
                advice_notes::find($id)->delete();
                return redirect()->route('adviceNotes.create')->with('success', 'Advice Note Deleted successfully!');
            }
            #************** END**********#
            #*********** INVOICE HAS CONTROL NUMBER ***********#
            if ($value->control_number != Null) {
                if (env('APP_STATUS') == 1) {
                    $status = $this->CancelInvoiceFromSp($data, $id); // if their is control number in invoice, cancel control number first from billing system.
                } else {
                    $status = 1;
                }
                if ($status == 1) {
                    if (!canceled_advice_notes::where('advice_note_id', $id)->exists()) {
                        canceled_advice_notes::create(['id' => Str::uuid(), 'advice_note_id' => $id, 'canceled_by' => Auth::user()->user_uuid, 'reasons' => $request->reasons]);
                    }
                    $this->ClearBadgeAllocated($id); // remove badges from Allocation Table
                    $this->RemoveAdviceNoteFromList($id); // cancel advice note and remove company from exhibitor;
                    advice_notes::find($id)->update(['advice_note_status' => 'CANCELED']);
                    return redirect()->route('adviceNotes.create')->with('success', config('Messages.200'));
                } else {
                    return back()->with('fail', config('Messages.500')); // failed to delete from SP database.
                }
            }
            return redirect()->route('adviceNotes.create')->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    # ----- Review Invoice Discount -----#
    public function reviewInvoiceDiscount(Request $request, $id)
    {
        try {
            if ($request->user()->cannot('apply-discount')) {
                return back()->with('fail', permission_denied_message('apply-discount'));
            }
            $adviceNotes = advice_notes::leftJoin('companies', 'companies.companyID', '=', 'advice_notes.company_id')
                ->leftJoin('users', 'advice_notes.user_id', '=', 'users.user_uuid')
                ->leftJoin('roles', 'users.role', '=', 'roles.id')
                ->leftJoin('events', 'advice_notes.event', '=', 'events.event_id')
                ->leftJoin('users as requester', 'advice_notes.initially_assessed_by', '=', 'requester.user_uuid')
                ->leftJoin('users as approver', 'advice_notes.finally_assessed_by', '=', 'approver.user_uuid')
                ->where('advice_notes.advice_note_id', $id)
                ->get([
                    'advice_notes.advice_note_id',
                    'companies.companyName',
                    'companies.registrationID',
                    'advice_notes.total_amount',
                    'advice_notes.currency',
                    'advice_notes.sp_invoice_no',
                    'advice_notes.discount',
                    'advice_notes.discount_reasons',
                    'advice_notes.discount_attachment',
                    'advice_notes.initially_assessed_by',
                    'advice_notes.finally_assessed_by',
                    'advice_notes.discountAmount',
                    'requester.first_name as requester_first_name',
                    'requester.last_name as requester_last_name',
                    'approver.first_name as approver_first_name',
                    'approver.last_name as approver_last_name',
                ]);
            $comments = Comment::leftJoin('users', 'comments.commentedBy', '=', 'users.user_uuid')
                ->leftJoin('roles', 'users.role', '=', 'roles.id')
                ->where('comments.referenceId', $id)
                ->orderBy('comments.commentDate')
                ->get([
                    'comments.commentId',
                    'comments.discount_attachment',
                    'comments.commentedBy',
                    'comments.comment',
                    'comments.commentDate',
                    'users.first_name',
                    'users.last_name',
                    'roles.name',
                ]);
            // Older uploads stored only the invoice path, with the upload time in the filename.
            $legacyAttachment = $adviceNotes->first()->discount_attachment ?? null;
            if ($legacyAttachment && !$comments->contains('discount_attachment', $legacyAttachment)
                && preg_match('/_(\d{14})\.pdf$/i', $legacyAttachment, $match)) {
                $matches = $comments->filter(fn ($comment) =>
                    date('YmdHis', strtotime($comment->commentDate)) === $match[1]
                );
                if ($matches->count() === 1 && !$matches->first()->discount_attachment) {
                    $matches->first()->discount_attachment = $legacyAttachment;
                }
            }

            return view('advice_note.InvoiceDiscountManagement', compact('adviceNotes', 'comments'));
        } catch (\Throwable $th) {
            report($th);
            return redirect()->route('discount_requests.index')->with('fail', 'We could not open that discount review. Please try again.');
        }
    }

    #---- Apply Discount -----#
    public function applyDiscount(Request $request)
    {
        try {
            if ($request->user()->cannot('apply-discount') && $request->user()->cannot('apply-discount')) {
                return back()->with('fail', permission_denied_message('apply-discount', 'You do not have permission to request a discount.'));
            }
            $validator = Validator::make($request->all(), [
                'discount_mode' => 'required|in:percent,amount',
                'discount' => 'required|numeric|gt:0',
                'discount_reasons' => 'required',
                'discount_attachment' => $this->discountAttachmentRules(),
            ], [
                'discount_mode.required' => 'Please choose whether to request the discount by percent or amount.',
                'discount_mode.in' => 'Please choose whether to request the discount by percent or amount.',
                'discount.required' => 'Please enter the discount percent or amount.',
                'discount.gt' => 'Please enter a discount greater than 0.',
                'discount_reasons.required' => 'Please tell us why this discount is needed.',
                'discount_attachment.max' => 'Please upload a supporting document no larger than 1 MB.',
                'discount_attachment.mimes' => 'Please upload a PDF file.',
            ]);
            if ($validator->fails()) {
                return back()->withInput()->with('fail', $validator->errors()->first());
            }
            $id = $request->adviceNoteId;
            $invoice = advice_notes::leftJoin('companies', 'companies.companyID', '=', 'advice_notes.company_id')
                ->where('advice_notes.advice_note_id', $id)
                ->first(['advice_notes.advice_note_id', 'advice_notes.discount', 'advice_notes.total_amount', 'companies.registrationID']);
            if (!$invoice) {
                return back()->with('fail', 'We could not find that invoice.');
            }
            if ($invoice->discount > 0) {
                return back()->with('fail', 'A discount has already been requested for this invoice.');
            }

            $totalAmount = (float) $invoice->total_amount;
            if ($totalAmount <= 0) {
                return back()->withInput()->with('fail', 'This invoice has no total amount to discount.');
            }

            $requestedValue = (float) $request->discount;
            if ($request->discount_mode === 'amount') {
                $maxAmount = ceil(($totalAmount * 0.5) * 100) / 100;
                if ($requestedValue > $maxAmount) {
                    return back()->withInput()->with('fail', 'Please enter a discount amount greater than 0 and not more than 50% of the invoice total.');
                }
                $discountAmount = round($requestedValue, 2);
                $discountPercent = round(($discountAmount / $totalAmount) * 100, 2);
            } else {
                if ($requestedValue > 50) {
                    return back()->withInput()->with('fail', 'Please enter a discount greater than 0% and not more than 50%.');
                }
                $discountPercent = round($requestedValue, 2);
                $discountAmount = ceil(($totalAmount * ($discountPercent / 100)) * 100) / 100;
            }

            if ($discountPercent <= 0 || $discountPercent > 50) {
                return back()->withInput()->with('fail', 'Please enter a discount greater than 0 and not more than 50% of the invoice total.');
            }

            $attachmentUrl = $this->storeDiscountAttachment($request, $invoice->registrationID);
            advice_notes::find($id)->update([
                'discount' => $discountPercent,
                'discountAmount' => $discountAmount,
                'discount_reasons' => $request->discount_reasons,
                'discount_attachment' => $attachmentUrl,
                'initially_assessed_by' => Auth::user()->user_uuid,
            ]);
            Comment::create([
                'commentId' => Str::uuid(),
                'commentedBy' => Auth::user()->user_uuid,
                'comment' => $request->discount_reasons,
                'referenceId' => $id,
                'discount_attachment' => $attachmentUrl,
            ]);
            return back()->with('success', 'Your discount request has been sent. Another officer will review it.');
        } catch (\Throwable $th) {
            return back()->with('fail', 'We could not send the discount request. Please try again.');
        }
    }

    private function discountAttachmentRules(): array
    {
        return ['bail', 'nullable', 'file', 'max:1024', 'mimes:pdf', function ($attribute, $file, $fail) {
            if (strtolower($file->getClientOriginalExtension()) !== 'pdf') {
                $fail('Please upload a PDF file.');
            }
        }];
    }

    private function storeDiscountAttachment(Request $request, $registrationID)
    {
        if (!$request->hasFile('discount_attachment')) {
            return null;
        }

        $file = $request->file('discount_attachment');
        $safeRegistrationID = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $registrationID) ?: 'UNKNOWN';
        $fileName = 'discount_' . $safeRegistrationID . '_' . Str::uuid() . '.pdf';
        $uploadPath = public_path('uploads');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        $file->move($uploadPath, $fileName);

        return 'uploads/' . $fileName;
    }


    public function approveDiscount(Request $request)
    {
        try {
            if ($request->user()->cannot('apply-discount')) {
                return back()->with('fail', permission_denied_message('apply-discount', 'You do not have permission to review this discount request.'));
            }
            $validator = Validator::make($request->all(), [
                'comment' => 'required',
                'descision' => 'required|in:UNDER_REVIEW,APPROVED',
                'discount_attachment' => $this->discountAttachmentRules(),
            ], [
                'comment.required' => 'Please add a short comment with your decision.',
                'descision.required' => 'Please choose whether to keep this under review or approve it.',
                'discount_attachment.max' => 'Please upload a supporting document no larger than 1 MB.',
                'discount_attachment.mimes' => 'Please upload a PDF file.',
            ]);
            if ($validator->fails()) {
                return back()->withInput()->with('fail', $validator->errors()->first());
            }
            $id = $request->adviceNoteId;
            $invoice = advice_notes::leftJoin('companies', 'companies.companyID', '=', 'advice_notes.company_id')
                ->where('advice_notes.advice_note_id', $id)
                ->first(['advice_notes.*', 'companies.registrationID']);
            if (!$invoice) {
                return back()->with('fail', 'We could not find that invoice.');
            }
            if (!empty($invoice->finally_assessed_by)) {
                return back()->with('fail', 'This discount has already been approved.');
            }
            $discount = $invoice->discount;

            if ($request->descision == 'APPROVED') {
                if ($request->user()->cannot('approve-discount')) {
                    return back()->with('fail', permission_denied_message('approve-discount', 'You do not have permission to approve this discount.'));
                }
                if (Auth::user()->user_uuid == $invoice->initially_assessed_by) {
                    return back()->with('fail', 'You requested this discount, so another officer needs to approve it.');
                }
                if ($invoice->with_holding_tax > 0) {
                    return back()->with('fail', 'Please clear withholding tax before approving this discount, then apply it again to the new VAT.');
                }
            }

            $attachmentUrl = $this->storeDiscountAttachment($request, $invoice->registrationID);
            if ($attachmentUrl) {
                advice_notes::where('advice_note_id', $id)->whereNull('discount_attachment')
                    ->update(['discount_attachment' => $attachmentUrl]);
            }
            Comment::create([
                'commentId' => Str::uuid(),
                'commentedBy' => Auth::user()->user_uuid,
                'comment' => $request->comment,
                'referenceId' => $id,
                'discount_attachment' => $attachmentUrl,
            ]);

            if ($request->descision == 'APPROVED') {
                $particulars = particulars::where('advice_note_id', $id)->get();
                foreach ($particulars as  $value) {
                    $discountAmount = ($discount / 100) * $value->cost_for_one_particular;
                    $cost = ceil(($value->cost_for_one_particular - $discountAmount) * 100) / 100;
                    particulars::find($value->particular_id)
                        ->update(['cost_for_one_particular' => $cost]);
                }
                $part = particulars::where('advice_note_id', $id)->get();
                $amountAfterDisWithoutVat = 0;
                $vat = 0;
                foreach ($part as  $value) {
                    $amountAfterDisWithoutVat = $amountAfterDisWithoutVat + ($value->particular_quantity * $value->cost_for_one_particular);
                }
                if (advice_notes::find($id)->vat == 1) {
                    $vat = ceil(($amountAfterDisWithoutVat * 0.18) * 100) / 100;
                }

                $totalAmount = ceil(($amountAfterDisWithoutVat + $vat) * 100) / 100;
                $adviceNote = advice_notes::find($id);
                $discountAmount = ceil(($adviceNote->total_amount * ($adviceNote->discount / 100)) * 100) / 100;

                $adviceNote->update([
                    'finally_assessed_by' => Auth::user()->user_uuid,
                    'total_amount' => $totalAmount,
                    'balance' => $totalAmount,
                    'total_vat_amount' => $vat,
                    'discountAmount' => $discountAmount,
                ]);
                return back()->with('success', 'The discount has been approved and applied to this invoice.');
            }

            return back()->with('success', 'Your comment has been added. This request is still under review.');
        } catch (\Throwable $th) {
            return back()->with('fail', 'We could not save your review. Please try again.');
        }
    }
}
