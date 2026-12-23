<?php

namespace App\Http\Middleware;

use App\Services\ContractGate;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * On requests that add badges, car stickers or extra services.
 * Exhibitors are sent to sign first; staff may go on but are told.
 */
class RequireSignedContract
{
    public function handle(Request $request, Closure $next)
    {
        // Only adding is covered; opening pages, editing and cancelling are not.
        $adds = $request->isMethod('post') || $request->routeIs('reuse_badges.update');
        $user = $request->user();
        $company = $adds && $user ? app(ContractGate::class)->unsigned($this->companyID($request)) : null;
        if (!$company) {
            return $next($request);
        }

        if ((int) $user->account_type !== 1) {
            $message = "{$company->companyName} must sign the exhibition contract (exhibitor and witness) before requesting badges, car stickers or extra services.";
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['status' => 2, 'fail' => $message . ' Open "My Contracts" to sign.']);
            }

            return back()->with('fail', $message . ' Use the "Sign contract" button on this page.');
        }

        $response = $next($request);
        $note = "Saved, but {$company->companyName} has not completed its exhibition contract yet. Please remind them to sign.";
        if ($response instanceof \Illuminate\Http\JsonResponse) {
            $data = $response->getData(true);
            if (($data['status'] ?? null) === 1) {
                $response->setData(['success' => $note] + $data);
            }
        } elseif ($request->session()->has('success')) {
            $request->session()->forget('success');
            $request->session()->flash('warning', $note);
        }

        return $response;
    }

    private function companyID(Request $request): ?string
    {
        if ($member = $request->route('reuse_badge')) {
            return DB::table('company_members')->where('member_id', $member)->value('company_id');
        }
        // Badges for an associate use its parent company's slots.
        if ($request->filled('associateCompany')) {
            return DB::table('companies')->where('companyID', $request->associateCompany)->value('associate_company');
        }

        return $request->input('company_id') ?: $request->input('customer_name');
    }
}
