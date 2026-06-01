<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use WeatherApp\WeatherService;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if ($argc < 2) {
    echo "Please provide a city name.\n";
    echo "Example: php weather.php London\n";
    exit(1);
}

$city = $argv[1];

$weatherService = new WeatherService();

echo "Getting weather for {$city}...\n\n";

$weather = $weatherService->getWeather($city);

echo "City: " . $weather['city'] . "\n";
echo "Temperature: " . $weather['temperature'] . "°C\n";
echo "Description: " . $weather['description'] . "\n";
echo "Humidity: " . $weather['humidity'] . "%\n";