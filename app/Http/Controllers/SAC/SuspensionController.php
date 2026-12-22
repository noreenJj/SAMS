<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\ParticipantSuspension;
use App\Models\SAC\SuspensionDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuspensionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of suspensions.
     */
    public function index(Request $request)
    {
        $query = ParticipantSuspension::with(['company', 'user', 'documents']);

        // Filter by user if not admin
        if (Auth::user()->account_type != 1) {
            $query->where('userID', Auth::user()->id);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by year
        if ($request->has('year') && $request->year != '') {
            $query->where('exhibition_year', $request->year);
        }

        $suspensions = $query->orderBy('created_at', 'DESC')->paginate(25);

        return view('SAC.suspension.index', compact('suspensions'));
    }

    /**
     * Show the form for creating a new suspension.
     */
    public function create()
    {
        $companies = \App\Models\companies::orderBy('companyName', 'ASC')
            ->where('status', 1)
            ->get();

        return view('SAC.suspension.create', compact('companies'));
    }

    /**
     * Store a new suspension (admin only).
     */
    public function store(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'companyID' => 'required|exists:companies,companyID',
            'userID' => 'nullable|exists:users,id',
            'exhibition_year' => 'required',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        try {
            ParticipantSuspension::create([
                'companyID' => $request->companyID,
                'userID' => $request->userID,
                'exhibition_year' => $request->exhibition_year,
                'reason' => $request->reason,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'ACTIVE',
                'suspended_by' => Auth::user()->id,
            ]);

            return redirect()->route('suspension.index')
                ->with('success', 'Suspension created successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified suspension.
     */
    public function show($id)
    {
        $suspension = ParticipantSuspension::with(['documents', 'company', 'user'])
            ->findOrFail($id);

        if (Auth::user()->account_type != 1 && $suspension->userID != Auth::user()->id) {
            abort(403, 'Unauthorized');
        }

        return view('SAC.suspension.show', compact('suspension'));
    }

    /**
     * Upload documents for a suspension (participant).
     */
    public function uploadDocuments(Request $request, $id)
    {
        $request->validate([
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string|max:2000',
        ]);

        try {
            $suspension = ParticipantSuspension::findOrFail($id);

            // Check permission
            if (Auth::user()->account_type != 1 && $suspension->userID != Auth::user()->id) {
                abort(403, 'Unauthorized');
            }

            // Update status to PENDING_REVIEW
            $suspension->update(['status' => 'PENDING_REVIEW']);

            // Handle file uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('suspension_documents/' . date('Y/m'), 'public');

                    SuspensionDocument::create([
                        'suspension_id' => $suspension->suspension_id,
                        'document_type' => 'APPEAL',
                        'document_name' => $file->getClientOriginalName(),
                        'document_path' => $path,
                        'document_mime' => $file->getMimeType(),
                        'document_size' => $file->getSize(),
                        'notes' => $request->notes,
                        'uploaded_by' => Auth::user()->id,
                    ]);
                }
            }

            return redirect()->route('suspension.show', $id)
                ->with('success', 'Documents uploaded successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }

    /**
     * Approve or reject a suspension appeal (admin only).
     */
    public function review(Request $request, $id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:CLEARED,REJECTED',
            'admin_comment' => 'nullable|string|max:2000',
        ]);

        try {
            $suspension = ParticipantSuspension::findOrFail($id);

            $suspension->update([
                'status' => $request->status,
                'description' => $suspension->description . "\n\n[Review by Admin]: " . $request->admin_comment,
            ]);

            return redirect()->route('suspension.show', $id)
                ->with('success', 'Suspension ' . strtolower($request->status) . ' successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }
}