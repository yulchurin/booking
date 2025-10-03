<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $name
 * @property null|string $description
 * @property null|string $price
 * @property int $duration In minutes
 * @property int $user_id
 * @property User $user
 * @property int $service_category_id
 * @property ServiceCategory $serviceCategory
 * @property int $city_id
 * @property City $city
 * @property string $address
 * @property Point|null $location
 * @property string $timezone
 * @property-read null|string $distance
 */
class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'user_id',
        'service_category_id',
        'city_id',
        'address',
        'location',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'location' => Point::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
