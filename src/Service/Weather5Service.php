<?php

namespace App\Service;

use App\Enum\City;

/**
 * dummy weather service
 */
class Weather5Service
{
    /**
     * @return array{temperature:int,condition:string}|null
     */
    public function fetchWeatherData(string $city): ?array
    {
        // This is a stub. In a real application, you would call an external API.
        $dummyData = [
            'New York' => ['temperature' => 22, 'condition' => '晴れ'],
            'London' => ['temperature' => 16, 'condition' => '曇り'],
            'Tokyo' => ['temperature' => 28, 'condition' => '雨'],
        ];

        return $dummyData[$city] ?? null;
    }

    public function convertToFahrenheit(float $celsius): float
    {
        return round($celsius * 9 / 5 + 32, 1);
    }
}