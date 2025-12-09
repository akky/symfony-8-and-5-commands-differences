<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use App\Service\Weather5Service;

class Weather5Command extends Command
{
    private Weather5Service $weatherService;

    protected static string $defaultName = 'app:weather5';

    public function __construct(Weather5Service $weatherService)
    {
        $this->weatherService = $weatherService;
        parent::__construct(self::$defaultName);
    }

    protected function configure(): void
    {
        $this
            ->setDescription('都市名から現在の天気を得る (オプションで華氏を指定可能)')
            ->addArgument('city', InputArgument::REQUIRED, '天気を知りたい都市名')
            ->addOption('fahrenheit', 'f', InputOption::VALUE_NONE, '温度を華氏で表示する');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $city = $input->getArgument('city');
        if (!is_string($city)) {
            throw new \InvalidArgumentException('City argument must be a string.');
        }
        $fahrenheit = $input->getOption('fahrenheit');

        // Fetch weather data using the service
        $weatherData = $this->weatherService->fetchWeatherData($city);

        if ($weatherData === null) {
            $output->writeln(sprintf('<error>都市 %s の天気情報は取得できませんでした。</error>', strval($city)));
            return Command::FAILURE;
        }

        $temperature = $weatherData['temperature'];
        $unit = '°C';

        if ($fahrenheit) {
            $temperature = $this->weatherService->convertToFahrenheit((float) $temperature);
            $unit = '°F';
        }

        $output->writeln(sprintf('現在の %s の天気: %s%s, %s', strval($city), $temperature, $unit, strval($weatherData['condition'])));

        return Command::SUCCESS;
    }
}