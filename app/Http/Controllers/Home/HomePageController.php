<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Advertisements\TextAdvertisement;
use App\Models\settings\events;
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
        $sponsors = EventSponsor::inRandomOrder()->get();
        $slidings = TextAdvertisement::live()
            ->orderBy('advertising_days', 'ASC')
            ->get();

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
            $featuredAds = collect();
            $liveAds = TextAdvertisement::where('status', 1)->paginate(12);
            $categories = collect();
        }

        $activeEvent = events::where('event_status', 1)->first([
            'event_id',
            'event_name',
            'event_start_date',
            'event_end_date',
            'event_location',
        ]);

        return view('home', compact(
            'sponsors',
            'slidings',
            'featuredAds',
            'liveAds',
            'categories',
            'activeEvent'
        ));
    }

    public function getAllTextAdvertisment(Request $request)
    {
        $sponsors = EventSponsor::all();
        return response()->json($sponsors, 200);
    }
}
