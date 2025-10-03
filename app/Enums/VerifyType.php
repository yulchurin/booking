<?php

namespace App\Enums;

enum VerifyType: string
{
    case PHONE = 'phone';
    case EMAIL = 'email';
}
