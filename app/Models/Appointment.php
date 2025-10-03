<?php

namespace App\Models;

use App\Casts\Phone;
use App\Enums\Status;
use Carbon\CarbonImmutable;
use Brick\PhoneNumber\PhoneNumber;
use App\Observers\AppointmentObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

/**
 * @property-read int $id
 * @property CarbonImmutable $start_time
 * @property CarbonImmutable $end_time
 * @property Status $status
 * @property null|string $comment
 * @property null|string $vendor_comment
 * @property int $vendor_id
 * @property int|null $client_id
 * @property int|null $service_id
 * @property User $client
 * @property User $vendor
 * @property Service $service
 * @property null|PhoneNumber $phone
 *
 * @method static Builder|Appointment upcoming()
 * @method static Builder|Appointment ofToday()
 * @method static Builder|Appointment past()
 * @method static Builder|Appointment stale()
 * @method static Builder|Appointment ofVendor(int $vendorId)
 * @method static Builder|Appointment ofClient(int $clientId)
 */
#[ObservedBy(AppointmentObserver::class)]
class Appointment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'start_time',
        'end_time',
        'status',
        'vendor_id',
        'client_id',
        'service_id',
        'comment',
        'vendor_comment',
        'phone',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'immutable_datetime',
            'end_time' => 'immutable_datetime',
            'status' => Status::class,
            'phone' => Phone::class,
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('start_time', '>', now());
    }

    public function scopeOfToday(Builder $query): void
    {
        $query->whereDate('start_time', now());
    }

    public function scopeOfVendor(Builder $query, int $vendorId): void
    {
        $query->where('vendor_id', $vendorId);
    }

    public function scopeOfClient(Builder $query, int $clientId): void
    {
        $query->where('client_id', $clientId);
    }

    public function scopePast(Builder $query): void
    {
        $query->where('start_time', '<', now());
    }

    public function scopeStale(Builder $query): void
    {
        $query->where(function ($q) {
            $q->where('start_time', '<', now())
                ->orWhereIn('status', [
                    Status::CANCELLED,
                    Status::PENDING,
                    Status::DECLINED,
                ]);
        })->where('start_time', '<', now());
    }
}
