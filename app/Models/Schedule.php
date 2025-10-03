<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property-read int $id
 * @property string|null $description
 * @property string $start_date
 * @property string $end_date
 * @property string $start_time
 * @property string $end_time
 * @property int $quant
 * @property string|null $break_start
 * @property string|null $break_end
 * @property array $days_of_week
 * @property bool $exclude_days_off
 * @property bool $auto_confirm
 * @property int $user_id
 * @property User $user
 * @property-read Collection<ScheduleException> $exceptions
 */
class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'quant',
        'break_start',
        'break_end',
        'days_of_week',
        'auto_confirm',
        'exclude_days_off',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'days_of_week' => 'array',
        ];
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ScheduleException::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasManyThrough
    {
        return $this->hasManyThrough(Appointment::class, User::class, 'id', 'vendor_id', 'user_id');
    }

    public function hasExceptionOn(CarbonInterface $startTime, CarbonInterface $endTime): bool
    {
        $slotStart = CarbonImmutable::parse($startTime);
        $slotEnd = CarbonImmutable::parse($endTime);

        foreach ($this->exceptions as $exception) {
            $exceptionStart = CarbonImmutable::parse("{$exception->start_date} {$exception->start_time}");
            $exceptionEnd = CarbonImmutable::parse("{$exception->end_date} {$exception->end_time}");

            if ($slotStart->lt($exceptionEnd) && $slotEnd->gt($exceptionStart)) {
                return true;
            }
        }

        return false;
    }
}
