<?php

namespace App\Domains\Auth\Http\Controllers\Frontend\Auth;

use App\Domains\Auth\Events\User\UserLoggedIn;
use App\Domains\Auth\Models\User;
use App\Domains\Auth\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OtpVerificationController
{
    public const SESSION_KEY = 'otp_auth';

    protected EmailOtpService $otpService;

    public function __construct(EmailOtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show the OTP verification form (C01, C07-C13).
     *
     * @return View|RedirectResponse
     */
    public function show(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (! $user) {
            return redirect()->route('frontend.auth.login')
                ->withErrors(['email' => 'Your session has ended. Please log in again.']);
        }

        $maxAttempts = (int) config('otp.max_attempts', 3);
        $maxCodes = (int) config('otp.max_codes_per_login', 3);
        $activeOtp = $this->otpService->getLatestUnconsumedOtp($user);
        $attemptsUsed = $activeOtp ? (int) $activeOtp->attempts : 0;
        $attemptsLeft = max(0, $maxAttempts - $attemptsUsed);
        $resendsLeft = $this->otpService->getResendsLeft($user);
        $maxResends = max(0, $maxCodes - 1);
        $cooldownRemaining = $this->otpService->getResendCooldownRemaining($user);
        $isLocked = $this->otpService->isLocked($user);
        $lockMinutes = $isLocked ? $this->otpService->getLockRemainingMinutes($user) : 0;

        $pending = $request->session()->get(self::SESSION_KEY, []);

        return view('frontend.auth.otp', [
            'maskedEmail' => $this->otpService->maskEmail($user->email),
            'attemptsLeft' => $attemptsLeft,
            'maxAttempts' => $maxAttempts,
            'resendsLeft' => $resendsLeft,
            'maxResends' => $maxResends,
            'cooldownRemaining' => $cooldownRemaining,
            'isLocked' => $isLocked,
            'lockMinutes' => $lockMinutes,
            'reusedNotice' => (bool) ($pending['reused_notice'] ?? false),
            'otpExpiresAt' => ($activeOtp && $activeOtp->expires_at->isFuture()) ? $activeOtp->expires_at : null,
            'showFinalResendWarning' => $resendsLeft === 0 && ! $isLocked,
        ]);
    }

    /**
     * Verify the submitted 6-digit OTP code (C06-C09, C12).
     */
    public function verify(Request $request): RedirectResponse
    {
        $user = $this->resolvePendingUser($request);
        if (! $user) {
            return redirect()->route('frontend.auth.login')
                ->withErrors(['email' => 'Your session has ended. Please log in again.']);
        }

        $digits = (int) config('otp.digits', 6);

        $request->validate([
            'otp' => ['required', 'digits:' . $digits],
        ], [
            'otp.required' => 'Please enter the ' . $digits . '-digit OTP code.',
            'otp.digits' => 'OTP code must be ' . $digits . ' digits.',
        ]);

        $result = $this->otpService->verifyOtp($user, (string) $request->input('otp'), $request);

        if ($result['status'] !== 'valid') {
            return redirect()->route('frontend.auth.otp.show')
                ->withErrors(['otp' => $result['message']]);
        }

        $pending = $request->session()->pull(self::SESSION_KEY, []);
        $remember = (bool) ($pending['remember'] ?? false);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        event(new UserLoggedIn($user));

        if (config('boilerplate.access.user.single_login') && $request->session()->has('password_hash_web')) {
            // Note: logoutOtherDevices requires plaintext password; handled by session rotation if configured
        }

        return redirect()->intended(route(homeRoute()));
    }

    /**
     * Resend a new OTP code (C10, C11).
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = $this->resolvePendingUser($request);
        if (! $user) {
            return redirect()->route('frontend.auth.login')
                ->withErrors(['email' => 'Your session has ended. Please log in again.']);
        }

        $result = $this->otpService->issueOtp($user, $request, true);

        $pending = $request->session()->get(self::SESSION_KEY, []);
        if ($result['status'] === 'sent') {
            $pending['reused_notice'] = false;
            $pending['expires_at'] = now()->addMinutes((int) config('otp.verification_session_minutes', 10))->toIso8601String();
            $request->session()->put(self::SESSION_KEY, $pending);

            return redirect()->route('frontend.auth.otp.show')
                ->with('status', $result['message']);
        }

        if ($result['status'] === 'locked') {
            return redirect()->route('frontend.auth.otp.show')
                ->withErrors(['otp' => $result['message']]);
        }

        return redirect()->route('frontend.auth.otp.show')
            ->withErrors(['otp' => $result['message']]);
    }

    /**
     * Cancel pending OTP verification and return to login (C13).
     */
    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('frontend.auth.login');
    }

    protected function resolvePendingUser(Request $request): ?User
    {
        $pending = $request->session()->get(self::SESSION_KEY);
        if (! is_array($pending) || empty($pending['user_id']) || empty($pending['expires_at'])) {
            return null;
        }

        try {
            $expiresAt = Carbon::parse($pending['expires_at']);
        } catch (\Throwable $e) {
            $request->session()->forget(self::SESSION_KEY);

            return null;
        }

        if ($expiresAt->isPast()) {
            $request->session()->forget(self::SESSION_KEY);

            return null;
        }

        $user = User::find($pending['user_id']);
        if (! $user || ! $user->isActive()) {
            $request->session()->forget(self::SESSION_KEY);

            return null;
        }

        return $user;
    }
}
