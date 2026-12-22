<?php

namespace App\Http\Requests\Auth;

use App\Models\logins;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'user_name' => ['required'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate()
    {
        // Find user by email with active account status
        $user = User::where('account_status', 1)
            ->where('email', $this->user_name)
            ->first();

        // Check user exists and password is correct
        if (!$user || !Hash::check($this->password, $user->password)) {
            throw ValidationException::withMessages([
                'user_name' => trans('auth.failed'),
            ]);
        }

        // Clean up login attempts for this IP/email (if any)
        // FIX: Check if $logins exists before trying to delete
        $logins = logins::where('requesting_ip', $this->ip())
            ->where('user_email', $this->user_name)
            ->first();

        if ($logins) {
            $logins->delete();
        }

        // Log the user in
        Auth::login($user, $this->boolean('remember'));

        // Clear rate limiter
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited()
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'user_name' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @return string
     */
    public function throttleKey()
    {
        return Str::lower($this->input('user_name')) . '|' . $this->ip();
    }
}