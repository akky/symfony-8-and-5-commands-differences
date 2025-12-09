<?php

namespace App\Service;

use App\Enum\City;

/**
 * Dummy weather service for examples.
 */
class Weather8Service
{
    /**
     * @return array{temperature:int,condition:string}|null
     */
    public function fetchWeatherData(City $city): ?array
    {
        // This is a stub. In a real application, you would call an external API.
        $dummyData = [
            City::NEW_YORK->value => ['temperature' => 22, 'condition' => '晴れ'],
            City::LONDON->value => ['temperature' => 16, 'condition' => '曇り'],
            City::TOKYO->value => ['temperature' => 28, 'condition' => '雨'],
        ];

        if (array_key_exists($city->value, $dummyData)) {
            return $dummyData[$city->value];
        }

        return null;
    }

    public function convertToFahrenheit(float $celsius): float
    {
        return round($celsius * 9 / 5 + 32, 1);
    }
}