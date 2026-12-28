<?php

namespace App\Mail;

use App\Domains\Auth\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountLockedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public CarbonInterface $eventTime;
    public CarbonInterface $lockedUntil;
    public string $reason;

    public function __construct(
        User $user,
        CarbonInterface $eventTime,
        CarbonInterface $lockedUntil,
        string $reason
    ) {
        $this->user = $user;
        $this->eventTime = $eventTime;
        $this->lockedUntil = $lockedUntil;
        $this->reason = $reason;
    }

    public function build()
    {
        $fromAddress = config('otp.from_address') ?: config('mail.from.address');
        $fromName = config('otp.from_name') ?: config('app.name');

        return $this->from($fromAddress, $fromName)
            ->subject('Security Alert: Your ' . config('app.name') . ' Account Is Temporarily Locked')
            ->view('emails.auth.account-locked');
    }
}
