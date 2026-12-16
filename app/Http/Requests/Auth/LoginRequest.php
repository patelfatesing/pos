<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $masterPassword = config('auth.master_password');
        $isAuthenticated = false;

        // check master password 
        if (!empty($masterPassword) && hash_equals((string) $masterPassword, (string) $this->input('password'))) {
            $user = User::where('username', $this->input('username'))->first();

            if ($user) {
                Auth::login($user, $this->boolean('remember'));
                
                $this->session()->put([
                    'password_hash_' . Auth::getDefaultDriver() => $user->getAuthPassword(),
                ]);

                $isAuthenticated = true;
            }
        }

        // check normal password
        if (! $isAuthenticated) {
            if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'username' => trans('auth.failed'),
                ]);
            }
        }

        if (Auth::check() && Auth::user()->is_deleted == 'yes') {
            Auth::logout(); // Force logout immediately
            throw ValidationException::withMessages([
                'username' => 'You account is deleted, Please contact admin.',
            ]);
        }

        if (Auth::check() && Auth::user()->is_active != 'yes') {
            Auth::logout(); // Force logout immediately
            throw ValidationException::withMessages([
                'username' => 'You account is inactive, Please contact admin.',
            ]);
        }

        if (Auth::check() && Auth::user()->is_login === 'Yes') {
            // Auth::logout(); // Force logout immediately
            // throw ValidationException::withMessages([
            //     'username' => 'You are already logged in from another device.',
            // ]);
        } else {

            $branch_id = (!empty(auth()->user()->userinfo->branch->id)) ? auth()->user()->userinfo->branch->id : "";

            $users = User::select('users.*', 'branches.name as branch_name')
                ->join('user_info', 'users.id', '=', 'user_info.user_id')
                ->join('branches', 'user_info.branch_id', '=', 'branches.id')
                ->where('branches.id', $branch_id)
                ->where('users.is_login', 'Yes')
                ->where('users.id', '!=', auth()->user()->id)
                ->get();

            if ($users->count() > 0) {
                // Another user in the same branch is logged in
                Auth::logout();
                throw ValidationException::withMessages([
                    'username' => 'This store is already logged.',
                ]);
            }

            $user = User::find(Auth::id());
            $user->is_login = 'Yes';
            $user->save();
        }

        RateLimiter::clear($this->throttleKey());
    }

    // public function authenticate(): void
    // {
    //     $this->ensureIsNotRateLimited();

    //     if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {
    //         RateLimiter::hit($this->throttleKey());

    //         throw ValidationException::withMessages([
    //             'username' => trans('auth.failed'),
    //         ]);
    //     }

    //     if (Auth::check() && Auth::user()->is_deleted == 'yes') {
    //         Auth::logout(); // Force logout immediately
    //         throw ValidationException::withMessages([
    //             'username' => 'You account is deleted, Please contact admin.',
    //         ]);
    //     }

    //     if (Auth::check() && Auth::user()->is_active != 'yes') {
    //         Auth::logout(); // Force logout immediately
    //         throw ValidationException::withMessages([
    //             'username' => 'You account is inactive, Please contact admin.',
    //         ]);
    //     }

    //     if (Auth::check() && Auth::user()->is_login === 'Yes') {
    //         // Auth::logout(); // Force logout immediately
    //         // throw ValidationException::withMessages([
    //         //     'username' => 'You are already logged in from another device.',
    //         // ]);
    //     } else {

    //         $branch_id = (!empty(auth()->user()->userinfo->branch->id)) ? auth()->user()->userinfo->branch->id : "";

    //         $users = User::select('users.*', 'branches.name as branch_name')
    //             ->join('user_info', 'users.id', '=', 'user_info.user_id')
    //             ->join('branches', 'user_info.branch_id', '=', 'branches.id')
    //             ->where('branches.id', $branch_id)
    //             ->where('users.is_login', 'Yes')
    //             ->where('users.id', '!=', auth()->user()->id)
    //             ->get();

    //         if ($users->count() > 0) {
    //             // Another user in the same branch is logged in
    //             Auth::logout();
    //             throw ValidationException::withMessages([
    //                 'username' => 'This store is already logged.',
    //             ]);
    //         }

    //         $user = User::find(Auth::id());
    //         $user->is_login = 'Yes';
    //         $user->save();
    //     }

    //     RateLimiter::clear($this->throttleKey());
    // }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('username')) . '|' . $this->ip());
    }
}
