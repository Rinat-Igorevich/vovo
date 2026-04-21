<?php
namespace App\Enums;

enum PerPage: int
{
    case SMALL = 15;
    case MEDIUM = 50;
    case LARGE = 100;

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
