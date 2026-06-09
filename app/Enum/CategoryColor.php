<?php

declare(strict_types=1);

namespace App\Enum;

enum CategoryColor: string
{
    case ELECTRONICS    = 'Electronics';
    case CLOTHING       = 'Clothing';
    case HOME_GARDEN    = 'Home & Garden';
    case SPORTS         = 'Sports';

    public static function getColor(string $string): string {
        return match (self::tryFrom($string)) {
            self::ELECTRONICS   => 'blue',
            self::CLOTHING      => 'green',
            self::HOME_GARDEN   => 'orange',
            self::SPORTS        => 'red',
            default             => 'gray'
        };
    }

    public static function getById(int $id): ?self
    {
        return match ($id) {
            1 => self::ELECTRONICS,
            2 => self::CLOTHING,
            3 => self::HOME_GARDEN,
            4 => self::SPORTS,
            default => null
        };

    }

}
