<?php

namespace App\Dto;

use App\Enum\City;
use Symfony\Component\Console\Attribute\Ask;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Validator\Constraints as Assert;

class WeatherInput
{
    #[Argument(description: '天気を知りたい都市名')]
    #[Ask('都市名を入れてください')]
    public City $city;

    #[Option(
        description: '温度を華氏で表示する',
        shortcut: 'f'
    )]
    public bool $fahrenheit = false;
}