<?php

namespace App\Casts;

use InvalidArgumentException;
use Illuminate\Database\Eloquent\Model;
use App\Dto\Schedule\DaysOfWeekJsonData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class DaysOfWeekColumnCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return DaysOfWeekJsonData::from($attributes['days_of_week']);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string|false
    {
        if (! $value instanceof DaysOfWeekJsonData) {
            throw new InvalidArgumentException('The given value is not an Address instance.');
        }

        return json_encode($value->toArray());
    }
}
