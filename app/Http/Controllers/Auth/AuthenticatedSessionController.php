<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\logins;
use App\Models\settings\events;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.LoginPage');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $request->validate([
            'user_name' => 'max:50',
            'password'  => 'max:50',
        ]);

        try {
            // Set live event session
            $event = events::where('event_status', 1)->first();
            if ($event) {
                session(['liveEvent' => $event->event_id]);
            }

            // Check if account is suspended
            $suspended = User::where('email', $request->user_name)
                ->where('account_status', 0)
                ->first();
            if ($suspended) {
                return back()->withErrors([
                    'password' => 'This Account has been suspended. To activate it, contact the system Administrator!',
                ]);
            }

            // Check if account is not activated
            $unActivated = User::where('email', $request->user_name)
                ->where('account_status', 2)
                ->first();
            if ($unActivated) {
                return back()->withErrors([
                    'password' => 'This Account is not yet activated. Please check your email for the activation link from TanTrade.',
                ]);
            }

            // Authenticate user
            $request->authenticate();

            // Module is chosen on /startApp after login.
            session()->forget('moduleNo');

            // Update IP address (parameter binding — no SQL injection)
            $userId = Auth::id();
            if ($userId) {
                DB::table('users')
                    ->where('id', $userId)
                    ->update(['user_ip_address' => $request->ip()]);
            }

            // Regenerate session (prevents fixation attacks)
            $request->session()->regenerate();

            return redirect()->route('startApp')
                ->with('success', 'Successfully logged in');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Incorrect username or password!')
                ->withInput($request->only('user_name'));
        }
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update(['user_ip_address' => null]);

            DB::table('logins')
                ->where('user_email', $user->email)
                ->delete();
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}