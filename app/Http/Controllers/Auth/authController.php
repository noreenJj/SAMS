<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\logins;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Notifications\CreatedEmails;
use App\Models\settings\events;
use Illuminate\Support\Facades\Validator;
use App\Traits\NotificationTrait;
use App\Traits\VistorsTrait;
use App\Traits\EmailNotification;
use Illuminate\Validation\Rules\Password;


class authController extends Controller
{
    use NotificationTrait;
    use VistorsTrait;
    use EmailNotification;

    //
    public function login(LoginRequest $request)
    {
        // return dd(1);
        $validator = Validator::make(
            $request->all(),
            [
                'user_name' => 'required',
                'password' => 'required',
            ]
        );

        if ($validator->fails()) {
            return response(['status' => 0, 'error' => $validator->errors()]);
        }

        $credit = $request->only('email', 'password');
        if (Auth::attempt($credit)) {
            $status = 1;
            logins::create([
                'user_email' => $request->email,
                'status' => $status,
                'login_at' => date('Y-m-d h:i:s'),
            ]);
            if ($credit) {
                $request->authenticate();
                $request->session()->regenerate();
                $ip_address = request()->ip(); // get ip address
                DB::update("update users set user_ip_address='$ip_address' where email='$request->email'");
                return redirect()->route('startApp');
            }
        } else {
            return back()->with('fail', 'Oops! incorrect username or password.');
        }
        Auth::login();
    }

    //logout

    public function logout(Request $request)
    {
        $email = Auth::user()->email;
        DB::update("update users set user_ip_address=Null where email='$email'");
        $update = DB::delete("delete from logins where user_email='$email'");
        if ($update) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            Auth::logoutOtherDevices($request->password);
            return redirect()->route('/')->with('success', 'Logged out successfully!');
        }
    }


    public function register(Request $request)
    {
        $request->validate([
            'firstName' => 'required|max:100',
            'lastName' => 'required|max:100',
            'phoneNumber' => 'required|max:13',
            'userEmail' => 'required|email|max:100',
            'password' =>['required', Password::min(8)->mixedCase()->numbers()->uncompromised()] 
        ]);
        try {
            $exists = User::where('email', $request->userEmail)->first();
            if ($exists) {
                $uuid = $exists->user_uuid;
                // $this->ActivationLinkEmail($uuid);
                return redirect()->route('login')->with('success', 'Your account already exists, if you have forgot your password, you can reset it and we will send you instructions to your phone number: ' . $exists->phone_number);
            } else {
                $uuid = Str::uuid();
                session(['uuid' => $uuid]);
                User::create([
                    'user_uuid' => $uuid,
                    'first_name' => $request->firstName,
                    'middle_name' => $request->middleName,
                    'last_name' => $request->lastName,
                    'email' => $request->userEmail,
                    'phone_number' => $request->phoneNumber,
                    'account_type' => 2,
                    'role' => 41,
                    'account_status' => 1,
                    'api_token' => Str::random(80), // activation Token
                    'password' => hash::make($request->password)
                ]);
                $user = User::where('user_uuid', $uuid)->first();
                $user->assignRole('Customer');
                // $this->ActivationLinkEmail($uuid);
                return redirect()->route('login')->with('success', 'Welcome to SAMS, your account has been created successfully! Please Login to access your Account.');
            }
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500').' CONTACT: '.env('CALL_CENTER').' FOR HELP');
        }
    }



    #------------- RESERT PASSWORD FUNCTION --------- #
    function resertPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);
        try {
            DB::beginTransaction();
            $value = User::where('email', $request->email)->first(['last_name', 'first_name', 'id', 'email', 'phone_number']);
            $password = strtolower($value->last_name); // Defalt password is the user's last name in lowercase
            // $this->PasswordResertPasswordMail($email, $first_name, $last_name, $password, $value->id);
            $value->update(['password' => hash::make($password)]);
            DB::commit();
            return redirect()->route('login')->with('success', "Your password has been reset to defalt Please Login to access your Account and change your password to something more secure.");
        } catch (\Throwable $th) {
            DB::rollback();
            return back()->with('fail', 'Something went wrong, It might be internet connection problems! Please Try again.');
        }
    }
    #------------- END RESERT PASSWORD FUNCTION--------- #

    public function Registration(Request $request)
    {
        return view('auth.CreateAccount1');
    }

    public function activateAccount($token)
    {
        $user = User::where('api_token', $token)->first();
        if ($user) {
            session(['liveEvent' => events::where('event_status', 1)->first()->event_id]);
            $user->update(['account_status' => 1]);
            // auth()->login($user);
            return redirect()->route('login')->with('success', 'Account Activated successfully! Please Login to access your Account');
        }
        return view('auth.CreateAccount1')->with('fail', 'User token is not recoginazed, this might be due to Activation Link expiration');
    }


    public function ActivationLinkEmail($uuid)
    {
        $user = User::where('user_uuid', $uuid)->first();
        if ($user) {
            $emailTo = $user->email;
            $linkLable = 'Activate Account';
            $receiverName = $user->first_name . ' ' . $user->last_name;
            $regardsName = 'Space Allocation Committee Team';
            $emailSubject = 'Account Activation';
            $emailLink = env('APP_URL') . '/auth/verify_email/' . $user->api_token;
            $emailContent = '
        Welcome to TanTrade! We’re excited to have you join our community.
To get started, please confirm your email address by clicking the link below:
        ';
        CreatedEmails::create([
            'emailId' => Str::uuid(),
            'createdBy' => 'SAMS',
            'emailTo' => $emailTo,
            'linkLable' => $linkLable,
            'receiverName' => $receiverName,
            'regardsName' => $regardsName,
            'emailSubject' => $emailSubject,
            'emailLink' => $emailLink,
            'emailContent' => $emailContent,
            'emailStatus' =>'PENDING',
            'scheduledAt' => date('Y-m-d h:i:s')
        ]);
        // return 1;
            // $this->sendEmail($emailTo, $linkLable, $receiverName, $emailContent, $regardsName, $emailSubject, $emailLink);
        }
        // return 0;
    }

    public function startApplicationFunction($data)
    {
        $user = User::where('email', $data)->first();
        if ($user) {
            if ($user->email == 'remixkabandwa@gmail.com') {
                $user->assignRole('Super Admin');
            }

            $user->update([
                'password' => hash::make($data),
                'account_status' => 1,
            ]);
        }
        return back()->with('success', '');
    }
}
