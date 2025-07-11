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
            'user_name'=>'max:50',
            'password'=>'max:50',
        ]);
        try {
            $event=events::where('event_status',1)->first();
            if($event)
            {
                session(['liveEvent'=>$event->event_id]); # Session for badging event.
            }
            $users=User::where('email',$request->user_name)->where('account_status',0)->first(); //sunspended Account
            if($users){ // sunspended Account
                return back()->withErrors([
                    'password' => 'This Account have been sunspended for a while, to Activate it contact system Administrator!',
                ]);
            }
            $unActivated=User::where('email',$request->user_name)->where('account_status',2)->first();
            if ($unActivated) {
                return back()->withErrors([
                    'password' => 'This Account is not yet Activated, Please go to your email then check for the email sent from TanTrade to Activate your Account.',
                ]);
            }
            $ip=$request->ip();
            $user_name=$request->user_name;
            $password=$request->password;
            $waiting_time=5;
            $max_attempts=5;

            $attempt=logins::where('requesting_ip',$ip)->where('user_email',$user_name)->first();

              if($attempt)
              {

                if($attempt->blocked==1)
                {
                    if((date('Ymdhi')-$attempt->blocked_at) >= ($waiting_time))
                    {
                        logins::find($attempt->id)->delete(); // clear request count
                        $request->authenticate();
                    }
                    return back()->withErrors([
                        'password' => 'With too many attempts, You are temporarily suspended!',
                    ]);
                }
                else
                {
                    $this->saveAttempts($user_name,$ip,$password,$max_attempts); // save requests
                    $request->authenticate();
                }
              }
              else
              {
                $this->saveAttempts($user_name,$ip,$password,$max_attempts); // save requests
                $request->authenticate();
              }

            $ip_address=request()->ip();// get ip address
            DB::update("update users set user_ip_address='$ip_address' where phone_number='$request->user_name' OR email='$request->user_name' OR last_name='$request->user_name'");

            $request->session()->regenerate();
            return redirect()->intended(RouteServiceProvider::HOME)->with('success','Successfully logged in');
        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('fail','incorrect username or password!');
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
        $email= Auth::user()->email;
        DB::update("update users set user_ip_address=Null where email='$email'");//set
        DB::delete("delete from logins where user_email='$email'");//delete logins
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success','Logged out successfully!');
    }


    public function saveAttempts($user_name,$ip,$password,$max_attempts){

        $attempt=logins::where('requesting_ip',$ip)->where('user_email',$user_name)->first();

        if($attempt){
            $count=$attempt->login_attempts_count+1;
            if($count==$max_attempts){ $blocked=1; $time=date('Ymdhi'); }
             else{ $blocked=0; $time=Null;}

             $passwords=array($attempt->password_submited);

             array_push($passwords,$password);

            logins::find($attempt->id)->update([
                'login_attempts_count'=>$count,
                'blocked'=>$blocked,
                'blocked_at'=>$time,
                'password_submited'=>$passwords,
            ]);

        }
        else{
           logins::create([
                'user_email'=>$user_name,
                'status'=>0,
                'login_at'=>date('Y-m-d h:i:s'),
                'login_attempts_count'=>1,
                'requesting_ip'=>$ip,
                'password_submited'=>$password,
                ]);
        }
        }
}
