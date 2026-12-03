<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\DiscountRequest;
use App\Models\SAC\DiscountDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DiscountRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of discount requests.
     */
    public function index(Request $request)
    {
        $query = DiscountRequest::with(['company', 'user']);

        // Filter by user if not admin
        if (Auth::user()->account_type != 1) {
            $query->where('userID', Auth::user()->id);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by exhibition year
        if ($request->has('year') && $request->year != '') {
            $query->where('exhibition_year', $request->year);
        }

        $requests = $query->orderBy('created_at', 'DESC')->paginate(25);

        return view('SAC.discount.index', compact('requests'));
    }

    /**
     * Show the form for creating a new discount request.
     */
    public function create(Request $request)
    {
        $companies = \App\Models\companies::orderBy('companyName', 'ASC')
            ->where('status', 1)
            ->get();

        $years = \App\Models\settings\events::orderBy('event_id', 'DESC')->get();

        return view('SAC.discount.create', compact('companies', 'years'));
    }

    /**
     * Store a newly created discount request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'companyID' => 'required|exists:companies,companyID',
            'exhibition_year' => 'required',
            'discount_type' => 'required|string|max:100',
            'requested_amount' => 'required|numeric|min:0',
            'reason' => 'required|string|max:2000',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        try {
            $discountRequest = DiscountRequest::create([
                'companyID' => $request->companyID,
                'userID' => Auth::user()->id,
                'exhibition_year' => $request->exhibition_year,
                'discount_type' => $request->discount_type,
                'requested_amount' => $request->requested_amount,
                'status' => 'PENDING',
                'reason' => $request->reason,
            ]);

            // Handle file uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('discount_documents/' . date('Y/m'), 'public');

                    DiscountDocument::create([
                        'discount_request_id' => $discountRequest->discount_request_id,
                        'document_type' => $request->document_type ?? 'SUPPORTING',
                        'document_name' => $file->getClientOriginalName(),
                        'document_path' => $path,
                        'document_mime' => $file->getMimeType(),
                        'document_size' => $file->getSize(),
                        'uploaded_by' => Auth::user()->id,
                    ]);
                }
            }

            return redirect()->route('discount.index')
                ->with('success', 'Discount request submitted successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified discount request.
     */
    public function show($id)
    {
        $discountRequest = DiscountRequest::with(['documents', 'company', 'user'])
            ->findOrFail($id);

        // Check permission
        if (Auth::user()->account_type != 1 && $discountRequest->userID != Auth::user()->id) {
            abort(403, 'Unauthorized');
        }

        return view('SAC.discount.show', compact('discountRequest'));
    }

    /**
     * Approve or reject a discount request.
     */
    public function approve(Request $request, $id)
    {
        // Only internal users can approve
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:APPROVED,REJECTED',
            'approved_amount' => 'required_if:status,APPROVED|numeric|min:0',
            'admin_comment' => 'nullable|string|max:2000',
        ]);

        try {
            $discountRequest = DiscountRequest::findOrFail($id);

            $discountRequest->update([
                'status' => $request->status,
                'approved_amount' => $request->status === 'APPROVED' ? $request->approved_amount : 0,
                'admin_comment' => $request->admin_comment,
                'approved_by' => Auth::user()->id,
                'approved_at' => now(),
            ]);

            return redirect()->route('discount.show', $id)
                ->with('success', 'Discount request ' . strtolower($request->status) . ' successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }
}