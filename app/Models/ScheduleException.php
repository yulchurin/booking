<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $start_date
 * @property string $end_date
 * @property string $start_time
 * @property string $end_time
 * @property string|null $description
 * @property int $user_id
 * @property User $user
 * @property int $schedule_id
 * @property Schedule $schedule
 */
class ScheduleException extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'description',
        'user_id',
        'schedule_id',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
