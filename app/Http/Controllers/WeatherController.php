<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class WeatherController extends Controller
{
    private string $apiKey;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openweather.api_key');
        $this->apiUrl = config('services.openweather.api_url');
    }

    public function getCurrentWeather(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Invalid city name. Please enter a valid city.',
                'details' => $validator->errors(),
            ], 422);
        }

        $city = $request->input('city');
        $cacheKey = "weather_current_{$city}";

        try {
            // Cache for 10 minutes
            $weatherData = Cache::remember($cacheKey, 600, function () use ($city) {
                $response = Http::timeout(10)->get("{$this->apiUrl}/weather", [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->failed()) {
                    if ($response->status() === 404) {
                        throw new \Exception('City not found. Please check the spelling and try again.');
                    }
                    throw new \Exception('Unable to fetch weather data. Please try again later.');
                }

                return $response->json();
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'city' => $weatherData['name'],
                    'country' => $weatherData['sys']['country'],
                    'temperature' => round($weatherData['main']['temp'], 1),
                    'feels_like' => round($weatherData['main']['feels_like'], 1),
                    'condition' => $weatherData['weather'][0]['main'],
                    'description' => $weatherData['weather'][0]['description'],
                    'icon' => $weatherData['weather'][0]['icon'],
                    'humidity' => $weatherData['main']['humidity'],
                    'wind_speed' => round($weatherData['wind']['speed'], 1),
                    'pressure' => $weatherData['main']['pressure'],
                    'timestamp' => now()->toIso8601String(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    public function getForecast(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string|min:2|max:100',
            'days' => 'integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Invalid input parameters.',
                'details' => $validator->errors(),
            ], 422);
        }

        $city = $request->input('city');
        $days = $request->input('days', 5);
        $cacheKey = "weather_forecast_{$city}_{$days}";

        try {
            // Cache for 30 minutes
            $forecastData = Cache::remember($cacheKey, 1800, function () use ($city) {
                $response = Http::timeout(10)->get("{$this->apiUrl}/forecast", [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->failed()) {
                    if ($response->status() === 404) {
                        throw new \Exception('City not found. Please check the spelling and try again.');
                    }
                    throw new \Exception('Unable to fetch forecast data. Please try again later.');
                }

                return $response->json();
            });

            // Process forecast data - get one entry per day at noon
            $dailyForecasts = collect($forecastData['list'])
                ->filter(fn($item) => str_contains($item['dt_txt'], '12:00:00'))
                ->take($days)
                ->map(fn($item) => [
                    'date' => $item['dt_txt'],
                    'temperature' => round($item['main']['temp'], 1),
                    'temp_min' => round($item['main']['temp_min'], 1),
                    'temp_max' => round($item['main']['temp_max'], 1),
                    'condition' => $item['weather'][0]['main'],
                    'description' => $item['weather'][0]['description'],
                    'icon' => $item['weather'][0]['icon'],
                    'humidity' => $item['main']['humidity'],
                    'wind_speed' => round($item['wind']['speed'], 1),
                ])
                ->values();

            return response()->json([
                'success' => true,
                'data' => [
                    'city' => $forecastData['city']['name'],
                    'country' => $forecastData['city']['country'],
                    'forecasts' => $dailyForecasts,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
