<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParticipationRulesController extends Controller
{
    public function index()
    {
        $rules = DB::table('contract_versions')
            ->where('document_type', 'RULES')
            ->where('is_active', 1)
            ->orderByDesc('version_number')
            ->first();

        if (!$rules) {
            $rules = (object) [
                'document_type' => 'Participation Rules',
                'content' => 'Rules not yet uploaded. Please contact admin.',
                'version_number' => 'N/A',
                'created_at' => null,
            ];
        }

        return view('SAC.rules.index', compact('rules'));
    }

    public function accept(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'version_number' => 'required|string',
            'accepted' => 'accepted',
        ]);

        DB::table('rules_acceptances')->insert([
            'id' => \Illuminate\Support\Str::uuid(),
            'userID' => Auth::user()->user_uuid,
            'version_number' => $request->version_number,
            'ip_address' => $request->ip(),
            'accepted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Rules accepted successfully. You can now proceed with application.');
    }
}