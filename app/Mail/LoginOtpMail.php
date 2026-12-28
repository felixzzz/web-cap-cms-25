<?php

namespace App\Mail;

use App\Domains\Auth\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $code;
    public CarbonInterface $requestedAt;
    public CarbonInterface $expiresAt;
    public int $deliveryNumber;
    public int $maxCodes;
    public int $ttlMinutes;
    public int $maxAttempts;
    public int $lockMinutes;

    public function __construct(
        User $user,
        string $code,
        CarbonInterface $requestedAt,
        CarbonInterface $expiresAt,
        int $deliveryNumber,
        int $maxCodes,
        int $ttlMinutes,
        int $maxAttempts,
        int $lockMinutes
    ) {
        $this->user = $user;
        $this->code = $code;
        $this->requestedAt = $requestedAt;
        $this->expiresAt = $expiresAt;
        $this->deliveryNumber = $deliveryNumber;
        $this->maxCodes = $maxCodes;
        $this->ttlMinutes = $ttlMinutes;
        $this->maxAttempts = $maxAttempts;
        $this->lockMinutes = $lockMinutes;
    }

    public function build()
    {
        $fromAddress = config('otp.from_address') ?: config('mail.from.address');
        $fromName = config('otp.from_name') ?: config('app.name');

        return $this->from($fromAddress, $fromName)
            ->subject('Admin Sign-In OTP for ' . config('app.name'))
            ->view('emails.auth.login-otp');
    }
}
