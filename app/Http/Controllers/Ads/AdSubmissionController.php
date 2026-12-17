<?php

namespace App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use App\Models\Advertisements\TextAdvertisement;
use App\Models\companies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdSubmissionController extends Controller
{
    /** List the current user's ads */
    public function my(Request $request)
    {
        $company = $this->currentCompany($request);
        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company profile is linked to your account.');
        }

        $ads = TextAdvertisement::where('company_id', $company->id)
            ->orWhere('user_id', $request->user()->id)
            ->orderByDesc('paid_at')
            ->orderByDesc('approved_at')
            ->paginate(15);

        return view('ads.my', compact('ads', 'company'));
    }

    /** Show the submission form */
    public function create(Request $request)
    {
        $company = $this->currentCompany($request);
        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company profile is linked to your account.');
        }

        $packages = config('ad_packages');

        return view('ads.create', compact('packages', 'company'));
    }

    /** Store a new ad (status=pending) */
    public function store(Request $request)
    {
        $company = $this->currentCompany($request);
        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company profile is linked to your account.');
        }

        $packages = config('ad_packages');
        $rules = [
            'package_type'       => 'required|in:' . implode(',', array_keys($packages)),
            'advertisement_title' => 'required|string|max:150',
            'imageDescription'   => 'required|string|max:2000',
            'advertisement_link' => 'nullable|url|max:500',
            'category'           => 'required|string|max:50',
            'region'             => 'required|string|max:50',
            'contact_email'      => 'required|email|max:150',
            'contact_phone'      => 'required|string|max:30',
            'image'              => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
        $validated = $request->validate($rules);

        $pkg = $packages[$validated['package_type']];

        // Store image
        $imagePath = $request->file('image')->store('uploads/ads', 'public');

        $adId = 'ADV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $ad = new TextAdvertisement();
        $ad->advertisement_id      = $adId;
        $ad->advertisement_title   = $validated['advertisement_title'];
        $ad->advertisement_link    = $validated['advertisement_link'] ?? null;
        $ad->imageDescription      = $validated['imageDescription'];
        $ad->slidingImage          = 'storage/' . $imagePath;
        $ad->advertising_days      = (string) $pkg['duration_days'];
        $ad->status                = 0;
        $ad->company_id            = $company->id;
        $ad->user_id               = $request->user()->id;
        $ad->company_name          = $company->name;
        $ad->package_type          = $validated['package_type'];
        $ad->amount_paid           = $pkg['price'];
        $ad->payment_status        = 'pending';
        $ad->payment_reference     = 'AD-' . strtoupper(Str::random(10));
        $ad->category              = $validated['category'];
        $ad->region                = $validated['region'];
        $ad->contact_email         = $validated['contact_email'];
        $ad->contact_phone         = $validated['contact_phone'];
        $ad->save();

        return redirect()->route('ads.show', $ad->advertisement_id)
            ->with('success', 'Ad submitted. Complete payment to unlock admin review.');
    }

    /** Show ad detail + payment instructions */
    public function show(Request $request, string $id)
    {
        $company = $this->currentCompany($request);
        $ad = TextAdvertisement::findOrFail($id);

        $isOwner = $company && (int) $ad->company_id === (int) $company->id;
        $isAdmin = $request->user()->hasRole('Admin') ?? false;

        if (!$isOwner && !$isAdmin) {
            abort(403);
        }

        $packages = config('ad_packages');
        return view('ads.show', compact('ad', 'company', 'packages'));
    }

    /** Upload payment proof */
    public function uploadProof(Request $request, string $id)
    {
        $company = $this->currentCompany($request);
        $ad = TextAdvertisement::findOrFail($id);

        abort_unless($company && (int) $ad->company_id === (int) $company->id, 403);
        abort_unless(in_array($ad->payment_status, ['pending']), 400, 'Payment proof is not expected at this stage.');

        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($ad->payment_proof && Storage::disk('public')->exists(str_replace('storage/', '', $ad->payment_proof))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $ad->payment_proof));
        }

        $path = $request->file('payment_proof')->store('uploads/payment-proofs', 'public');
        $ad->payment_proof = 'storage/' . $path;
        $ad->payment_proof_uploaded_at = now();
        $ad->save();

        return back()->with('success', 'Payment proof uploaded. Admin will verify shortly.');
    }

    // ------------------------------------------------------------------
    private function currentCompany(Request $request)
    {
        return companies::where('user_id', $request->user()->id)->first();
    }
}