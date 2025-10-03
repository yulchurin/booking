<?php

namespace App\Enums;

enum VerifyOperation: string
{
    case RESET = 'reset';
    case VERIFY = 'verify';
}
