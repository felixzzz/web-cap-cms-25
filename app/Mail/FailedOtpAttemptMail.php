<?php

namespace App\Mail;

use App\Domains\Auth\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FailedOtpAttemptMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public CarbonInterface $eventTime;
    public int $attemptsRemaining;

    public function __construct(User $user, CarbonInterface $eventTime, int $attemptsRemaining)
    {
        $this->user = $user;
        $this->eventTime = $eventTime;
        $this->attemptsRemaining = $attemptsRemaining;
    }

    public function build()
    {
        $fromAddress = config('otp.from_address') ?: config('mail.from.address');
        $fromName = config('otp.from_name') ?: config('app.name');

        return $this->from($fromAddress, $fromName)
            ->subject('Security Alert: Failed OTP Attempt for ' . config('app.name'))
            ->view('emails.auth.failed-otp-attempt');
    }
}
