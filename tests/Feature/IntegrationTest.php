<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class IntegrationTest extends TestCase
{
    public function test_github_repositories_integration_returns_normalized_data(): void
    {
        Http::fake([
            'api.github.com/search/repositories*' => Http::response([
                'items' => [
                    [
                        'id' => 12345,
                        'name' => 'campus-connect',
                        'full_name' => 'edu/campus-connect',
                        'description' => 'A RESTful API Gateway',
                        'html_url' => 'https://github.com/edu/campus-connect',
                        'stargazers_count' => 42,
                        'forks_count' => 10,
                        'language' => 'PHP',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/v1/integrations/github/repositories?query=campus-connect');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'meta' => [
                    'provider' => 'github',
                ],
            ])
            ->assertJsonPath('data.0.name', 'campus-connect')
            ->assertJsonPath('data.0.stars', 42);
    }

    public function test_github_repositories_handles_rate_limit_gracefully(): void
    {
        Http::fake([
            'api.github.com/search/repositories*' => Http::response([
                'message' => 'API rate limit exceeded',
            ], 403),
        ]);

        $response = $this->getJson('/api/v1/integrations/github/repositories?query=rate-limited-test');

        $response->assertStatus(429)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'PROVIDER_RATE_LIMITED',
                    'provider' => 'github',
                ],
            ]);
    }

    public function test_weather_integration_returns_current_campus_weather(): void
    {
        Http::fake([
            'api.open-meteo.com/v1/forecast*' => Http::response([
                'latitude' => 6.5244,
                'longitude' => 3.3792,
                'current_units' => [
                    'temperature_2m' => '°C',
                ],
                'current' => [
                    'temperature_2m' => 28.5,
                    'relative_humidity_2m' => 75,
                    'weather_code' => 2,
                    'wind_speed_10m' => 12.4,
                    'time' => '2026-09-10T12:00:00Z',
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/v1/integrations/weather?latitude=6.5244&longitude=3.3792');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'temperature' => 28.5,
                    'unit' => '°C',
                    'condition' => 'Partly cloudy',
                    'relative_humidity' => 75,
                ],
                'meta' => [
                    'provider' => 'open_meteo',
                ],
            ]);
    }

    public function test_jsonplaceholder_crud_operations(): void
    {
        Http::fake([
            'jsonplaceholder.typicode.com/posts?_limit=10' => Http::response([
                ['id' => 1, 'title' => 'Test Post 1', 'body' => 'Content 1', 'userId' => 1],
                ['id' => 2, 'title' => 'Test Post 2', 'body' => 'Content 2', 'userId' => 1],
            ], 200),
            'jsonplaceholder.typicode.com/posts/1' => Http::response([
                'id' => 1,
                'title' => 'Test Post 1',
                'body' => 'Content 1',
                'userId' => 1,
            ], 200),
            'jsonplaceholder.typicode.com/posts' => Http::response([
                'id' => 101,
                'title' => 'New Mock Post',
                'body' => 'Mock content.',
                'userId' => 1,
            ], 201),
        ]);

        // GET posts
        $listResponse = $this->getJson('/api/v1/integrations/jsonplaceholder/posts');
        $listResponse->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Test Post 1');

        // GET single post
        $singleResponse = $this->getJson('/api/v1/integrations/jsonplaceholder/posts/1');
        $singleResponse->assertStatus(200)
            ->assertJsonPath('data.id', 1);

        // POST create
        $createResponse = $this->postJson('/api/v1/integrations/jsonplaceholder/posts', [
            'title' => 'New Mock Post',
            'body' => 'Mock content.',
            'userId' => 1,
        ]);
        $createResponse->assertStatus(201)
            ->assertJsonPath('data._simulated', true);
    }

    public function test_x_returns_not_configured_when_no_token_present(): void
    {
        config(['services.x.bearer_token' => null]);

        $response = $this->getJson('/api/v1/integrations/x/posts');

        $response->assertStatus(503)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'PROVIDER_NOT_CONFIGURED',
                    'provider' => 'x',
                ],
            ]);
    }

    public function test_google_calendar_returns_not_configured_when_no_oauth_present(): void
    {
        config([
            'services.google.calendar.client_id' => null,
            'services.google.calendar.client_secret' => null,
        ]);

        $response = $this->getJson('/api/v1/integrations/google/calendar/events');

        $response->assertStatus(503)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'PROVIDER_NOT_CONFIGURED',
                    'provider' => 'google_calendar',
                ],
            ]);
    }
}
