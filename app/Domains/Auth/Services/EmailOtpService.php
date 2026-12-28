<?php

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Models\LoginOtp;
use App\Domains\Auth\Models\User;
use App\Mail\AccountLockedMail;
use App\Mail\FailedOtpAttemptMail;
use App\Mail\LoginOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class EmailOtpService
{
    public function maskEmail(?string $email): string
    {
        if (! $email || ! str_contains($email, '@')) {
            return '***';
        }

        [$local, $domain] = explode('@', $email, 2);
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible . '***@' . $domain;
    }

    public function isLocked(User $user): bool
    {
        if (! $user->otp_locked_until) {
            return false;
        }

        if ($user->otp_locked_until->isFuture()) {
            return true;
        }

        // Lock has expired; clear it so quotas start fresh
        $user->forceFill([
            'failed_login_attempts' => 0,
            'otp_codes_sent' => 0,
            'otp_locked_until' => null,
            'otp_lock_reason' => null,
        ])->save();

        return false;
    }

    public function getLockRemainingMinutes(User $user): int
    {
        if (! $user->otp_locked_until || $user->otp_locked_until->isPast()) {
            return 0;
        }

        return max(1, (int) ceil(now()->diffInSeconds($user->otp_locked_until) / 60));
    }

    public function getLatestActiveOtp(User $user): ?LoginOtp
    {
        return $user->loginOtps()
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
    }

    public function getLatestUnconsumedOtp(User $user): ?LoginOtp
    {
        return $user->loginOtps()
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();
    }

    public function getResendCooldownRemaining(User $user): int
    {
        $latest = $user->loginOtps()->latest('id')->first();
        if (! $latest) {
            return 0;
        }

        $cooldown = (int) config('otp.resend_cooldown_seconds', 60);
        $elapsed = $latest->created_at->diffInSeconds(now());

        return max(0, $cooldown - $elapsed);
    }

    public function getResendsLeft(User $user): int
    {
        $maxCodes = (int) config('otp.max_codes_per_login', 3);

        return max(0, $maxCodes - (int) $user->otp_codes_sent);
    }

    /**
     * Issue and email a new OTP, or reuse an active one when logging in again.
     *
     * @return array{status: string, message: string, otp?: LoginOtp, reused?: bool, remaining_seconds?: int, locked_minutes?: int}
     */
    public function issueOtp(User $user, Request $request, bool $isResend = false): array
    {
        if ($this->isLocked($user)) {
            $minutes = $this->getLockRemainingMinutes($user);

            return [
                'status' => 'locked',
                'locked_minutes' => $minutes,
                'message' => "Akun dikunci sementara. Silakan coba lagi dalam {$minutes} menit.",
            ];
        }

        // Reuse valid active OTP when user returns to Sign In and logs in again (Slide 24)
        if (! $isResend) {
            $active = $this->getLatestActiveOtp($user);
            if ($active) {
                return [
                    'status' => 'reused',
                    'reused' => true,
                    'otp' => $active,
                    'message' => 'Enter the six-digit code from your previous email.',
                ];
            }
        }

        if ($isResend) {
            $remaining = $this->getResendCooldownRemaining($user);
            if ($remaining > 0) {
                return [
                    'status' => 'cooldown',
                    'remaining_seconds' => $remaining,
                    'message' => 'A code was requested recently. You can resend once every ' . config('otp.resend_cooldown_seconds', 60) . ' seconds.',
                ];
            }
        }

        $maxCodes = (int) config('otp.max_codes_per_login', 3);
        if ((int) $user->otp_codes_sent >= $maxCodes) {
            $this->lockUser(
                $user,
                "Exceeded maximum OTP code requests ({$maxCodes})",
                $request
            );

            $lockMinutes = (int) config('otp.lock_minutes', 60);

            return [
                'status' => 'locked',
                'locked_minutes' => $lockMinutes,
                'message' => "Akun dikunci sementara karena batas permintaan kode OTP tercapai. Silakan coba lagi dalam {$lockMinutes} menit.",
            ];
        }

        $digits = (int) config('otp.digits', 6);
        $ttlMinutes = (int) config('otp.ttl_minutes', 5);
        $maxAttempts = (int) config('otp.max_attempts', 3);
        $lockMinutes = (int) config('otp.lock_minutes', 60);
        $deliveryNumber = (int) $user->otp_codes_sent + 1;

        $code = $this->generateNumericCode($digits);
        $requestedAt = now();
        $expiresAt = $requestedAt->copy()->addMinutes($ttlMinutes);

        try {
            Mail::to($user->email)->send(new LoginOtpMail(
                $user,
                $code,
                $requestedAt,
                $expiresAt,
                $deliveryNumber,
                $maxCodes,
                $ttlMinutes,
                $maxAttempts,
                $lockMinutes
            ));
        } catch (Throwable $e) {
            Log::error('Failed to send login OTP email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            $this->logAuthActivity($user, 'OTP email failed to send', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'send_failed',
                'message' => 'Gagal mengirim kode OTP. Silakan coba lagi atau hubungi administrator.',
            ];
        }

        // Invalidate previous unconsumed OTPs only after new email succeeds
        $user->loginOtps()->whereNull('consumed_at')->update(['consumed_at' => now()]);

        $otp = $user->loginOtps()->create([
            'code_hash' => Hash::make($code),
            'delivery_number' => $deliveryNumber,
            'attempts' => 0,
            'expires_at' => $expiresAt,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $user->forceFill([
            'otp_codes_sent' => $deliveryNumber,
        ])->save();

        $this->logAuthActivity($user, $isResend ? 'OTP resent' : 'OTP sent', [
            'delivery_number' => $deliveryNumber,
            'max_codes' => $maxCodes,
            'ip' => $request->ip(),
        ]);

        return [
            'status' => 'sent',
            'reused' => false,
            'otp' => $otp,
            'message' => $isResend
                ? 'A new code has been sent.'
                : 'We sent a 6-digit code to ' . $this->maskEmail($user->email),
        ];
    }

    /**
     * Verify the provided OTP code against the user's latest unconsumed OTP.
     *
     * @return array{status: string, message: string, attempts_left?: int, locked_minutes?: int}
     */
    public function verifyOtp(User $user, string $code, Request $request): array
    {
        if ($this->isLocked($user)) {
            $minutes = $this->getLockRemainingMinutes($user);

            return [
                'status' => 'locked',
                'locked_minutes' => $minutes,
                'message' => "Akun dikunci sementara. Silakan coba lagi dalam {$minutes} menit.",
            ];
        }

        $otp = $this->getLatestUnconsumedOtp($user);

        if (! $otp) {
            return [
                'status' => 'expired',
                'message' => 'This code has expired. Request a new one.',
            ];
        }

        if ($otp->isExpired()) {
            $otp->update(['consumed_at' => now()]);

            $this->logAuthActivity($user, 'OTP verification failed (expired)', [
                'ip' => $request->ip(),
            ]);

            return [
                'status' => 'expired',
                'message' => 'This code has expired. Request a new one.',
            ];
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $attempts = (int) $otp->attempts + 1;
            $maxAttempts = (int) config('otp.max_attempts', 3);
            $attemptsLeft = max(0, $maxAttempts - $attempts);

            $otp->update(['attempts' => $attempts]);

            if ($attempts >= $maxAttempts) {
                $otp->update(['consumed_at' => now()]);
                $this->lockUser(
                    $user,
                    "{$maxAttempts} incorrect OTP attempts",
                    $request
                );

                $lockMinutes = (int) config('otp.lock_minutes', 60);

                return [
                    'status' => 'locked',
                    'locked_minutes' => $lockMinutes,
                    'message' => "Akun dikunci sementara karena {$maxAttempts} kali salah memasukkan kode OTP. Silakan coba lagi dalam {$lockMinutes} menit.",
                ];
            }

            $this->sendFailedAttemptAlert($user, $attemptsLeft, $request);

            $this->logAuthActivity($user, 'OTP verification failed (incorrect)', [
                'attempts' => $attempts,
                'attempts_left' => $attemptsLeft,
                'ip' => $request->ip(),
            ]);

            return [
                'status' => 'invalid',
                'attempts_left' => $attemptsLeft,
                'message' => "Incorrect code. {$attemptsLeft} attempts left.",
            ];
        }

        // Valid OTP: consume and reset all counters
        $otp->update(['consumed_at' => now()]);
        $user->loginOtps()->whereNull('consumed_at')->update(['consumed_at' => now()]);

        $user->forceFill([
            'failed_login_attempts' => 0,
            'otp_codes_sent' => 0,
            'otp_locked_until' => null,
            'otp_lock_reason' => null,
            'to_be_logged_out' => false,
        ])->save();

        $this->logAuthActivity($user, 'OTP verified successfully', [
            'ip' => $request->ip(),
        ]);

        return [
            'status' => 'valid',
            'message' => 'OTP verified.',
        ];
    }

    /**
     * Record a failed password attempt and lock account after threshold (Slide 28).
     */
    public function recordFailedPasswordAttempt(User $user, Request $request): bool
    {
        if ($this->isLocked($user)) {
            return true;
        }

        $maxPasswordAttempts = (int) config('otp.password_max_attempts', 5);
        $attempts = (int) $user->failed_login_attempts + 1;

        $user->forceFill([
            'failed_login_attempts' => $attempts,
        ])->save();

        $this->logAuthActivity($user, 'Login failed (incorrect password)', [
            'failed_login_attempts' => $attempts,
            'ip' => $request->ip(),
        ]);

        if ($attempts >= $maxPasswordAttempts) {
            $this->lockUser(
                $user,
                "{$maxPasswordAttempts} incorrect password attempts",
                $request
            );

            return true;
        }

        return false;
    }

    public function resetPasswordAttempts(User $user): void
    {
        if ((int) $user->failed_login_attempts > 0) {
            $user->forceFill(['failed_login_attempts' => 0])->save();
        }
    }

    public function lockUser(User $user, string $reason, Request $request): void
    {
        $now = now();
        $lockMinutes = (int) config('otp.lock_minutes', 60);
        $lockedUntil = $now->copy()->addMinutes($lockMinutes);

        $user->loginOtps()->whereNull('consumed_at')->update(['consumed_at' => $now]);

        $user->forceFill([
            'otp_locked_until' => $lockedUntil,
            'otp_lock_reason' => $reason,
        ])->save();

        try {
            Mail::to($user->email)->send(new AccountLockedMail(
                $user,
                $now,
                $lockedUntil,
                $reason
            ));
        } catch (Throwable $e) {
            Log::error('Failed to send account locked email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }

        $this->logAuthActivity($user, 'Account temporarily locked', [
            'reason' => $reason,
            'locked_until' => $lockedUntil->toDateTimeString(),
            'ip' => $request->ip(),
        ]);
    }

    /**
     * Unlock account, reset OTP quotas, and invalidate all active sessions on password reset (Slide 31).
     */
    public function unlockAndInvalidateAllSessions(User $user): void
    {
        $user->loginOtps()->whereNull('consumed_at')->update(['consumed_at' => now()]);

        $user->forceFill([
            'failed_login_attempts' => 0,
            'otp_codes_sent' => 0,
            'otp_locked_until' => null,
            'otp_lock_reason' => null,
            'remember_token' => Str::random(60),
            'to_be_logged_out' => true,
        ])->save();

        // Purge database sessions if using database session driver
        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $this->logAuthActivity($user, 'Password reset: account unlocked, OTP quotas reset, all sessions invalidated');
    }

    protected function sendFailedAttemptAlert(User $user, int $attemptsLeft, Request $request): void
    {
        try {
            Mail::to($user->email)->send(new FailedOtpAttemptMail(
                $user,
                now(),
                $attemptsLeft
            ));
        } catch (Throwable $e) {
            Log::error('Failed to send failed OTP attempt email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    protected function generateNumericCode(int $digits): string
    {
        $max = (10 ** $digits) - 1;

        return str_pad((string) random_int(0, $max), $digits, '0', STR_PAD_LEFT);
    }

    protected function logAuthActivity(User $user, string $description, array $properties = []): void
    {
        try {
            activity('auth')
                ->performedOn($user)
                ->causedBy($user)
                ->withProperties($properties)
                ->log($description);
        } catch (Throwable $e) {
            Log::warning('Failed to write auth activity log', [
                'user_id' => $user->id,
                'description' => $description,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
