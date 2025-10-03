<?php

namespace App\Dto\Authentication;

use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $nickname = null,
        public readonly ?string $email = null,
        public readonly ?string $phone = null,
    ) {}
}
