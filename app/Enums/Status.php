<?php

namespace App\Enums;

enum Status: string
{
    case PENDING = 'pending'; // booked by client but not confirmed
    case CONFIRMED = 'confirmed'; // booked, confirmed by vendor
    case CANCELLED = 'cancelled'; // cancelled by client
    case COMPLETED = 'completed'; // completed, all ok
    case DECLINED = 'declined'; // declined by vendor
    case MISSED = 'missed'; // client didnt come

    public function ruLabel(): string
    {
        return match ($this) {
            self::PENDING => 'в ожидании',
            self::CONFIRMED => 'подтверждено',
            self::CANCELLED => 'отменено',
            self::COMPLETED => 'завершено',
            self::DECLINED => 'отклонено',
            self::MISSED => 'пропущено',
        };
    }

    public static function unavailableToBook(): array
    {
        return [
            Status::CONFIRMED,
            Status::COMPLETED,
            Status::MISSED,
        ];
    }

    public static function availableToBook(): array
    {
        return [
            Status::PENDING,
            Status::CANCELLED,
            Status::DECLINED,
        ];
    }
}
