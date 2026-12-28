<?php

namespace App\Domains\Auth\Http\Controllers\Frontend\Auth;

use App\Domains\Auth\Events\User\UserLoggedIn;
use App\Domains\Auth\Models\User;
use App\Domains\Auth\Services\EmailOtpService;
use App\Rules\Captcha;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LangleyFoxall\LaravelNISTPasswordRules\PasswordRules;
use Laragear\TwoFactor\Facades\Auth2FA;

/**
 * Class LoginController.
 */
class LoginController
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    public function redirectPath()
    {
        return route(homeRoute());
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        if ($request->isNotFilled('2fa_code')) {
            $request->validate([
                $this->username() => [
                    'required',
                    'max:255',
                    'string',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                ],
                'password' => array_merge(['max:100'], PasswordRules::login()),
                'g-recaptcha-response' => ['required_if:captcha_status,true', new Captcha],
            ], [
                'email.regex' => __('The email is not valid email'),
                'g-recaptcha-response.required_if' => __('validation.required', ['attribute' => 'captcha']),
            ]);
        }
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        if (! config('otp.enabled', true)) {
            return $this->baseLogin($request);
        }

        $this->validateLogin($request);

        $email = Str::lower((string) $request->input($this->username()));
        $throttleKey = 'otp_login:' . $email . '|' . $request->ip();
        $maxRequests = (int) config('otp.login_max_requests', 10);
        $decaySeconds = (int) config('otp.login_decay_minutes', 5) * 60;

        // C04: Too many login requests (>10 in 5 minutes per email + IP)
        if (RateLimiter::tooManyAttempts($throttleKey, $maxRequests)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $formatted = $seconds >= 60
                ? ceil($seconds / 60) . ' menit'
                : $seconds . ' detik';

            return redirect()->route('frontend.auth.login')
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => "Terlalu banyak percobaan. Silakan coba lagi dalam {$formatted}.",
                ]);
        }

        RateLimiter::hit($throttleKey, $decaySeconds);

        $user = User::where('email', $request->input($this->username()))->first();
        $otpService = app(EmailOtpService::class);

        // Check temporary lock before checking password (Slide 28)
        if ($user && $otpService->isLocked($user)) {
            $minutes = $otpService->getLockRemainingMinutes($user);

            return redirect()->route('frontend.auth.login')
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => "Akun dikunci sementara. Silakan coba lagi dalam {$minutes} menit.",
                ]);
        }

        // Validate credentials WITHOUT creating a logged-in session (C14)
        $credentialsValid = Auth::validate($this->credentials($request));

        if (! $credentialsValid || ! $user) {
            if ($user) {
                $lockedNow = $otpService->recordFailedPasswordAttempt($user, $request);
                if ($lockedNow) {
                    $lockMinutes = (int) config('otp.lock_minutes', 60);

                    return redirect()->route('frontend.auth.login')
                        ->withInput($request->only($this->username(), 'remember'))
                        ->withErrors([
                            $this->username() => "Akun dikunci sementara karena 5 kali salah password. Silakan coba lagi dalam {$lockMinutes} menit.",
                        ]);
                }
            }

            // C02: Invalid email or password (no OTP sent)
            throw ValidationException::withMessages([
                $this->username() => ['Invalid email or password.'],
            ]);
        }

        // C03: Account inactive or blocked (no OTP sent)
        if (! $user->isActive()) {
            return redirect()->route('frontend.auth.login')
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => 'Akun anda tidak aktif. Hubungi Administrator.',
                ]);
        }

        $otpService->resetPasswordAttempts($user);

        // Issue or reuse active OTP (C01, C05, Slide 24)
        $result = $otpService->issueOtp($user, $request, false);

        if ($result['status'] === 'send_failed') {
            return redirect()->route('frontend.auth.login')
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => $result['message'],
                ]);
        }

        if ($result['status'] === 'locked') {
            return redirect()->route('frontend.auth.login')
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => $result['message'],
                ]);
        }

        RateLimiter::clear($throttleKey);

        // Store pending verification state in session (NOT authenticated yet!)
        $sessionMinutes = (int) config('otp.verification_session_minutes', 10);
        $request->session()->put(OtpVerificationController::SESSION_KEY, [
            'user_id' => $user->id,
            'remember' => $request->filled('remember'),
            'started_at' => now()->toIso8601String(),
            'expires_at' => now()->addMinutes($sessionMinutes)->toIso8601String(),
            'reused_notice' => ($result['status'] === 'reused'),
        ]);

        return redirect()->route('frontend.auth.otp.show')
            ->with('status', $result['message']);
    }

    /**
     * Fallback original login flow when OTP is disabled via config.
     */
    protected function baseLogin(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Overidden for 2FA
     * https://github.com/DarkGhostHunter/Laraguard#protecting-the-login.
     *
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        try {
            if (! config('otp.enabled', true) && config('boilerplate.access.user.admin_requires_2fa')) {

                return  Auth2FA::guard('web')->attempt(
                    $this->credentials($request),
                    $request->filled('remember')
                );

            } else {

                return $this->guard()->attempt(
                    $this->credentials($request),
                    $request->filled('remember')
                );
            }
        } catch (HttpResponseException $exception) {
            $this->incrementLoginAttempts($request);

            throw $exception;
        }
    }

    /**
     * The user has been authenticated.
     *
     * @param  Request  $request
     * @param $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        if (! $user->isActive()) {
            auth()->logout();

            return redirect()->route('frontend.auth.login')->withFlashDanger(__('Your account has been deactivated.'));
        }

        event(new UserLoggedIn($user));

        if (config('boilerplate.access.user.single_login')) {
            auth()->logoutOtherDevices($request->password);
        }
    }
}
