<?php

namespace App\Services\JWT;

use Illuminate\Support\Str;
use App\Exceptions\ActionException;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\UnauthorizedException;

class JwtService
{
    public function readToken(string $hashed): JwtPayload
    {
        if (Str::contains($hashed, 'token=')) {
            $hashed = Str::afterLast($hashed, 'token=');
        }

        $exploded = explode('.', $hashed);

        if (array_key_exists(1, $exploded) === false) {
            throw new ActionException('qr code hash is not correct. no data');
        }

        $payload = $exploded[0];
        $signature = $exploded[1];

        $payload = base64_decode($payload);

        if (Str::isJson($payload) === false) {
            throw new ActionException('qr code hash is not correct. not readable');
        }

        $jwtPayload = JwtPayload::from($payload);

        $secret = request()->user()->secret;

        if (empty($secret) === true) {
            throw new ActionException('qr code hash is not correct. no data');
        }

        if (! Hash::check($payload . $secret, base64_decode($signature))) {
            throw new UnauthorizedException('QR code has incorrect signature');
        }

        if (now()->greaterThan($jwtPayload->exp)) {
            throw new ActionException('QR code expired');
        }

        if ($jwtPayload->nbf && now()->lessThan($jwtPayload->nbf)) {
            throw new ActionException('QR code is not ready to be handled');
        }

        return $jwtPayload;
    }

    public function createToken(JwtPayload $payload): string
    {
        $secret = request()->user()->secret;
        $payload = $payload->toJson();
        $pass = Hash::make("$payload$secret");

        $payload = base64_encode($payload);
        $signature = base64_encode($pass);

        return "$payload.$signature";
    }
}
