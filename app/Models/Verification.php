<?php

namespace App\Models;

use App\Enums\VerifyType;
use Carbon\CarbonImmutable;
use App\Enums\VerifyOperation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $code
 * @property VerifyType $type
 * @property VerifyOperation $operation
 * @property bool $used
 * @property User $user
 * @property int $user_id
 * @property CarbonImmutable $expires_at
 */
class Verification extends Model
{
    use Prunable;

    public $timestamps = false;

    protected $fillable = [
        'code',
        'type',
        'operation',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'immutable_datetime',
            'type' => VerifyType::class,
            'operation' => VerifyOperation::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prunable(): Builder
    {
        return static::query()
            ->where('expires_at', '<=', now())
            ->orWhere('used', true);
    }
}
