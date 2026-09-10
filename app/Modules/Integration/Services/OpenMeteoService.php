<?php

declare(strict_types=1);

namespace App\Modules\Integration\Services;

use App\Infrastructure\Contracts\WeatherProviderInterface;
use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Modules\Integration\DTOs\WeatherData;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class OpenMeteoService implements WeatherProviderInterface
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string)config('services.open_meteo.base_url', 'https://api.open-meteo.com/v1');
        $this->timeout = (int)config('services.open_meteo.timeout', 10);
    }

    /**
     * Get current weather for latitude and longitude.
     *
     * @param float $latitude
     * @param float $longitude
     * @return WeatherData
     * @throws ExternalServiceException
     */
    public function getCurrentWeather(float $latitude, float $longitude): WeatherData
    {
        $roundedLat = round($latitude, 4);
        $roundedLon = round($longitude, 4);
        $cacheKey = "weather_{$roundedLat}_{$roundedLon}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($roundedLat, $roundedLon): WeatherData {
            try {
                $response = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->get('/forecast', [
                        'latitude' => $roundedLat,
                        'longitude' => $roundedLon,
                        'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                    ]);

                if (!$response->successful()) {
                    Log::error('Open-Meteo API response error: ' . $response->body());
                    throw new ExternalServiceException(
                        'Weather service returned an error.',
                        'PROVIDER_UNAVAILABLE',
                        'open_meteo',
                        Response::HTTP_BAD_GATEWAY
                    );
                }

                $data = $response->json();
                $current = $data['current'] ?? [];

                $weatherCode = (int)($current['weather_code'] ?? -1);
                $condition = $this->mapWeatherCode($weatherCode);

                return new WeatherData(
                    temperature: (float)($current['temperature_2m'] ?? 0.0),
                    unit: (string)($data['current_units']['temperature_2m'] ?? '°C'),
                    condition: $condition,
                    windSpeed: (float)($current['wind_speed_10m'] ?? 0.0),
                    relativeHumidity: (int)($current['relative_humidity_2m'] ?? 0),
                    latitude: $roundedLat,
                    longitude: $roundedLon,
                    recordedAt: (string)($current['time'] ?? now()->toIso8601String())
                );
            } catch (ExternalServiceException $e) {
                throw $e;
            } catch (Exception $e) {
                Log::error('Open-Meteo weather fetch error: ' . $e->getMessage());
                throw new ExternalServiceException(
                    'Unable to retrieve weather data from external provider.',
                    'PROVIDER_TIMEOUT',
                    'open_meteo',
                    Response::HTTP_GATEWAY_TIMEOUT,
                    $e
                );
            }
        });
    }

    /**
     * Map WMO Weather Interpretation Codes to readable descriptions.
     *
     * @param int $code
     * @return string
     */
    private function mapWeatherCode(int $code): string
    {
        return match ($code) {
            0 => 'Clear sky',
            1 => 'Mainly clear',
            2 => 'Partly cloudy',
            3 => 'Overcast',
            45, 48 => 'Foggy',
            51, 53, 55 => 'Drizzle',
            61, 63, 65 => 'Rain',
            71, 73, 75 => 'Snowfall',
            80, 81, 82 => 'Rain showers',
            95, 96, 99 => 'Thunderstorm',
            default => 'Unknown / Fair',
        };
    }
}
