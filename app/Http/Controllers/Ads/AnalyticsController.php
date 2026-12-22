<?php

namespace App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use App\Models\Advertisements\TextAdvertisement;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    /** Track view impression (fires once per session via JS) */
    public function trackView(Request $request, string $id)
    {
        $ad = TextAdvertisement::find($id);
        if (!$ad) return response()->json(['ok' => false], 404);

        // Session-based dedup: only count once per session per ad
        $sessionKey = 'ad_view_' . $ad->advertisement_id;
        if ($request->session()->has($sessionKey)) {
            return response()->json(['ok' => true, 'cached' => true]);
        }

        $ad->increment('views_count');
        $ad->last_viewed_at = now();
        $ad->save();

        $request->session()->put($sessionKey, true);

        return response()->json(['ok' => true]);
    }

    /** Track click + redirect to advertiser link */
    public function trackClick(Request $request, string $id)
    {
        $ad = TextAdvertisement::find($id);
        if (!$ad) {
            abort(404);
        }

        // Live check
        if ((int) $ad->status !== 1) {
            return redirect()->route('home')->with('error', 'This ad is no longer active.');
        }

        $ad->increment('clicks_count');
        $ad->last_clicked_at = now();
        $ad->save();

        $target = $ad->advertisement_link;

        if (!$target || !filter_var($target, FILTER_VALIDATE_URL)) {
            return redirect()->route('home')->with('info', 'This ad has no external link.');
        }

        return redirect()->away($target);
    }
}