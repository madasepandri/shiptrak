<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OpenWeatherService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.openweathermap.org/data/2.5';

    public function __construct()
    {
        $this->apiKey = config('services.openweather.api_key');
    }

    /**
     * Get current weather for a given location
     * 
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @return array|null
     */
    public function getCurrentWeather(float $lat, float $lon): ?array
    {
        // Cache key based on rounded coordinates (to avoid too many API calls)
        $cacheKey = sprintf('weather_%s_%s', round($lat, 2), round($lon, 2));

        // Cache for 10 minutes
        return Cache::remember($cacheKey, 600, function () use ($lat, $lon) {
            try {
                // Disable SSL verification for local dev environment
                $response = Http::withoutVerifying()->get("{$this->baseUrl}/weather", [
                    'lat' => $lat,
                    'lon' => $lon,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                    'lang' => 'id',
                ]);

                if ($response->successful()) {
                    $data = $response->json();

                    return [
                        'temperature' => $data['main']['temp'] ?? null,
                        'feels_like' => $data['main']['feels_like'] ?? null,
                        'humidity' => $data['main']['humidity'] ?? null,
                        'pressure' => $data['main']['pressure'] ?? null,
                        'description' => $data['weather'][0]['description'] ?? null,
                        'icon' => $data['weather'][0]['icon'] ?? null,
                        'wind_speed' => $data['wind']['speed'] ?? null,
                        'wind_deg' => $data['wind']['deg'] ?? null,
                        'clouds' => $data['clouds']['all'] ?? null,
                        'visibility' => $data['visibility'] ?? null,
                        'location_name' => $data['name'] ?? null,
                    ];
                }

                Log::warning('OpenWeather API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            } catch (\Exception $e) {
                Log::error('OpenWeather API error', [
                    'message' => $e->getMessage(),
                ]);

                return null;
            }
        });
    }

    /**
     * Get marine forecast (requires paid plan)
     * Falls back to regular weather if marine API is unavailable
     */
    public function getMarineForecast(float $lat, float $lon): ?array
    {
        // For now, use regular weather as marine API requires paid plan
        return $this->getCurrentWeather($lat, $lon);
    }

    /**
     * Get weather icon URL
     */
    public function getIconUrl(?string $icon): ?string
    {
        if (!$icon) {
            return null;
        }

        return "https://openweathermap.org/img/wn/{$icon}@2x.png";
    }
}
