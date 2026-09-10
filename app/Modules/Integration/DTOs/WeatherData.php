<?php

declare(strict_types=1);

namespace App\Modules\Integration\DTOs;

final readonly class WeatherData
{
    /**
     * @param float $temperature
     * @param string $unit
     * @param string $condition
     * @param float $windSpeed
     * @param int $relativeHumidity
     * @param float $latitude
     * @param float $longitude
     * @param string $recordedAt
     */
    public function __construct(
        public float $temperature,
        public string $unit,
        public string $condition,
        public float $windSpeed,
        public int $relativeHumidity,
        public float $latitude,
        public float $longitude,
        public string $recordedAt
    ) {}

    /**
     * Convert DTO to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'temperature' => $this->temperature,
            'unit' => $this->unit,
            'condition' => $this->condition,
            'wind_speed' => $this->windSpeed,
            'relative_humidity' => $this->relativeHumidity,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'recorded_at' => $this->recordedAt,
        ];
    }
}
