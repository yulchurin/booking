<?php

namespace App\Dto\Authentication;

use Illuminate\Support\Str;
use Spatie\LaravelData\Data;

class LoginData extends Data
{
    public function __construct(
        public string $email,
        public readonly string $password,
    ) {
        $this->email = Str::lower($this->email);
    }
}
