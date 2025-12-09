<?php

namespace App\Service;

use App\Enum\City;

/**
 * dummy weather service
 */
class Weather8Service
{
    public function fetchWeatherData(City $city): ?array
    {
        // This is a stub. In a real application, you would call an external API.
        $dummyData = [
            City::NEW_YORK->value => ['temperature' => 22, 'condition' => '晴れ'],
            City::LONDON->value => ['temperature' => 16, 'condition' => '曇り'],
            City::TOKYO->value => ['temperature' => 28, 'condition' => '雨'],
        ];

        return $dummyData[$city->value] ?? null;
    }

    public function convertToFahrenheit(float $celsius): float
    {
        return round($celsius * 9 / 5 + 32, 1);
    }
}