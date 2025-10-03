<?php

namespace App\Casts;

use Brick\PhoneNumber\PhoneNumber;
use App\Exceptions\ActionException;
use Illuminate\Database\Eloquent\Model;
use Brick\PhoneNumber\PhoneNumberFormat;
use Brick\PhoneNumber\PhoneNumberParseException;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class Phone implements CastsAttributes
{
    /**
     * @throws PhoneNumberParseException
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?PhoneNumber
    {
        if ($value === null || empty($key)) {
            return null;
        }

        return PhoneNumber::parse($attributes[$key]);
    }

    /**
     * @throws PhoneNumberParseException
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        if ($value === null) {
            return [$key => null];
        }

        if (! $value instanceof PhoneNumber) {
            $value = PhoneNumber::parse($value);
        }

        if (! $value->isValidNumber()) {
            throw new ActionException('Номер телефона введён не верно');
        }

        if (! $value->isPossibleNumber()) {
            throw new ActionException('Номер телефона вероятно не существует');
        }

        return [
            $key => $value->format(PhoneNumberFormat::E164),
        ];
    }
}
