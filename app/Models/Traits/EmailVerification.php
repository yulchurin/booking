<?php

namespace App\Models\Traits;

use App\Notifications\Auth\VerifyEmailNotification;

trait EmailVerification
{
    public function hasVerifiedEmail(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function getEmailForVerification(): ?string
    {
        return $this->email;
    }
}
