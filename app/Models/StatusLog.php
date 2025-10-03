<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $status
 * @property string $price
 * @property int $updated_by
 * @property int $appointment_id
 * @property object $snapshot
 */
class StatusLog extends Model
{
    protected $fillable = [
        'status',
        'price',
        'updated_by',
        'appointment_id',
        'snapshot',
    ];

    protected function casts(): array
    {
        return [
            'status' => Status::class,
            'snapshot' => 'object',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
