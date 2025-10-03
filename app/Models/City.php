<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $id
 * @property string $name
 * @property string $address
 * @property string|null $fias_id
 * @property Point|null $location
 * @property string|null $timezone
 */
class City extends Model
{
    protected $fillable = [
        'name',
        'address',
        'fias_id',
        'location',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'location' => Point::class,
        ];
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
