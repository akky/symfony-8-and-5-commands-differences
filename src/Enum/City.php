<?php

namespace App\Enum;

enum City: string
{
    case NEW_YORK = 'New York';
    case LONDON = 'London';
    case TOKYO = 'Tokyo';

    /**
     * Get all city names as an array.
     *
     * @return string[]
     */
    public static function getNames(): array
    {
        return array_map(fn(self $city) => $city->value, self::cases());
    }
}