<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Advertisements\TextAdvertisement;
use App\Models\sponsorships\EventSponsor;
use Illuminate\Http\Request;
use App\Traits\VistorsTrait;
use App\Traits\BackUpTrait;

class HomePageController extends Controller
{
    use VistorsTrait;
    use BackUpTrait;

    public function index(Request $request)
    {
        // === Legacy support ===
        $sponsors = EventSponsor::inRandomOrder()->get();
        $slidings = TextAdvertisement::where('status', 1)
            ->orderBy('advertising_days', 'ASC')
            ->get();

        // === New paid-ads platform ===
        try {
            $featuredAds = TextAdvertisement::featured()
                ->orderByDesc('paid_at')
                ->limit(6)
                ->get();

            $liveAds = TextAdvertisement::live()
                ->orderByDesc('paid_at')
                ->orderBy('advertising_days')
                ->paginate(12);

            $categories = TextAdvertisement::live()
                ->whereNotNull('category')
                ->distinct()
                ->pluck('category')
                ->filter()
                ->values();
        } catch (\Throwable $e) {
            // Safe fallback if migration hasn't run yet
            $featuredAds = collect();
            $liveAds = TextAdvertisement::where('status', 1)->paginate(12);
            $categories = collect();
        }

        return view('home', compact('sponsors', 'slidings', 'featuredAds', 'liveAds', 'categories'));
    }

    public function getAllTextAdvertisment(Request $request)
    {
        $sponsors = EventSponsor::all();
        return response()->json($sponsors, 200);
    }
}