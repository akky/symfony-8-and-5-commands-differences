<?php

namespace App\Command;

use App\Enum\City;
use App\Dto\WeatherInput;
use App\Service\Weather8Service;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\MapInput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

#[AsCommand(name: 'app:weather8')]
class Weather8Command
{
    public function __construct(
        private Weather8Service $weatherService,
        private ValidatorInterface $validator
    ) {}

    public function __invoke(
        #[MapInput] WeatherInput $inputDto,
        SymfonyStyle $io
    ): int {
        // Validate the DTO
        $violations = $this->validator->validate(value: $inputDto);

        if ($violations->count() > 0) {
            $this->displayValidationErrors(violations: $violations, io: $io);
            return Command::FAILURE;
        }

        $city = $inputDto->city;
        $fahrenheit = $inputDto->fahrenheit;

        // Fetch weather data using the service
        $weatherData = $this->weatherService->fetchWeatherData(city: $city);

        if ($weatherData === null) {
            $io->error(message: sprintf('都市 %s の天気情報は取得できませんでした。', $city->value));
            return Command::FAILURE;
        }

        $temperature = $weatherData['temperature'];
        $unit = '°C';

        if ($fahrenheit) {
            $temperature = $this->weatherService->convertToFahrenheit(celsius: (float) $temperature);
            $unit = '°F';
        }

        $io->success(message: sprintf('現在の %s の天気: %s%s, %s', $city->value, $temperature, $unit, (string) $weatherData['condition']));

        return Command::SUCCESS;
    }

    private function displayValidationErrors(ConstraintViolationListInterface $violations, SymfonyStyle $io): void
    {
        foreach ($violations as $violation) {
            $io->error(message: $violation->getMessage());
        }
    }
}