<?php

declare(strict_types=1);

namespace App\Infrastructure\Contracts;

use App\Modules\Integration\DTOs\WeatherData;

interface WeatherProviderInterface
{
    /**
     * Get current weather and forecast for given coordinates.
     *
     * @param float $latitude
     * @param float $longitude
     * @return WeatherData
     */
    public function getCurrentWeather(float $latitude, float $longitude): WeatherData;
}
