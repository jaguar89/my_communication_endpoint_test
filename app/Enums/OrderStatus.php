<?php

namespace App\Enums;

class OrderStatus
{
    public const PENDING = 'pending';
    public const PAID = 'paid';
    public const CANCELLED = 'cancelled';

    public static function values(): array {
        return [
            self::PENDING,
            self::PAID,
            self::CANCELLED,
        ];
    }


}
