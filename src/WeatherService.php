<?php

namespace WeatherApp;

use GuzzleHttp\Client;

class WeatherService
{
    private Client $client;

    private string $apiEndpoint = 'https://api.openweathermap.org/data/2.5/weather';

    private string $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = $_ENV['OPENWEATHER_API_KEY'];
    }

    public function getWeather(string $city): array
    {
        $response = $this->client->get($this->apiEndpoint, [
            'query' => [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric',
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        return [
            'city' => $data['name'],
            'temperature' => $data['main']['temp'],
            'description' => $data['weather'][0]['description'],
            'humidity' => $data['main']['humidity'],
        ];
    }
}