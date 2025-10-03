<?php

namespace App\Services\JWT;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

final class JwtPayload extends Data
{
    public function __construct(
        public ?string $iss = null,
        public ?string $sub = null,
        public ?string $jti = null,
        public ?string $aud = null,
        #[WithCast(DateTimeInterfaceCast::class, type: CarbonImmutable::class, format: 'U')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'U')]
        public ?CarbonInterface $exp = null,
        #[WithCast(DateTimeInterfaceCast::class, type: CarbonImmutable::class, format: 'U')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'U')]
        public ?CarbonInterface $iat = null,
        #[WithCast(DateTimeInterfaceCast::class, type: CarbonImmutable::class, format: 'U')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'U')]
        public ?CarbonInterface $nbf = null,
        public ?string $act = null,
        public mixed $opt = null,
    ) {
        if (! $iat) {
            $this->iat = now();
        }
        if (! $exp) {
            $this->exp = now()->addMinutes(120);
        }
    }
}
