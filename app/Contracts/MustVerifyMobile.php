<?php

namespace App\Contracts;

use DateTimeInterface;
use Brick\PhoneNumber\PhoneNumber;

interface MustVerifyMobile
{
    public function hasVerifiedMobile(): bool;

    public function markMobileAsVerified();

    public function sendMobileVerificationCode();

    public function getMobileForVerification(): ?PhoneNumber;

    public function setVerificationCode();

    public function getVerificationCode(): ?string;

    public function lastSmsTime(): ?DateTimeInterface;
}
