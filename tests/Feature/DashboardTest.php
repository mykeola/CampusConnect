<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Announcement\Models\Announcement;
use App\Modules\Event\Models\Event;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_aggregates_internal_and_external_data(): void
    {
        $user = User::create([
            'name' => 'Campus Admin',
            'email' => 'admin@campus.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        Event::create([
            'title' => 'Upcoming Hackathon',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(3),
            'created_by' => $user->id,
        ]);

        Announcement::create([
            'title' => 'Important Semester Notice',
            'content' => 'Campus services are active.',
            'published_at' => now(),
            'created_by' => $user->id,
        ]);

        Http::fake([
            'api.open-meteo.com/v1/forecast*' => Http::response([
                'current_units' => ['temperature_2m' => '°C'],
                'current' => [
                    'temperature_2m' => 26.0,
                    'relative_humidity_2m' => 70,
                    'weather_code' => 0,
                    'wind_speed_10m' => 8.0,
                    'time' => '2026-09-10T10:00:00Z',
                ],
            ], 200),
            'api.github.com/search/repositories*' => Http::response([
                'items' => [
                    [
                        'id' => 999,
                        'name' => 'campus-portal',
                        'full_name' => 'edu/campus-portal',
                        'description' => 'Student hub',
                        'html_url' => 'https://github.com/edu/campus-portal',
                        'stargazers_count' => 15,
                        'forks_count' => 3,
                        'language' => 'PHP',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/v1/dashboard');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Dashboard aggregated successfully.',
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    'announcements',
                    'upcoming_events',
                    'weather',
                    'developer_resources',
                    'social_updates',
                    'calendar_events',
                ],
                'meta' => [
                    'aggregated_at',
                    'providers',
                ],
            ])
            ->assertJsonPath('data.upcoming_events.0.title', 'Upcoming Hackathon')
            ->assertJsonPath('data.announcements.0.title', 'Important Semester Notice')
            ->assertJsonPath('meta.providers.database', 'available')
            ->assertJsonPath('meta.providers.weather', 'available')
            ->assertJsonPath('meta.providers.github', 'available');
    }

    public function test_dashboard_graceful_degradation_when_external_apis_fail(): void
    {
        $user = User::create([
            'name' => 'Campus Admin',
            'email' => 'admin@campus.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        Event::create([
            'title' => 'Resilience Test Event',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(2),
            'created_by' => $user->id,
        ]);

        // Simulate external API complete downtime
        Http::fake([
            'api.open-meteo.com/*' => Http::response(null, 500),
            'api.github.com/*' => Http::response(null, 500),
        ]);

        $response = $this->getJson('/api/v1/dashboard');

        // Dashboard must NEVER crash with 500!
        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.upcoming_events.0.title', 'Resilience Test Event')
            ->assertJsonPath('meta.providers.weather', 'unavailable')
            ->assertJsonPath('meta.providers.github', 'unavailable');
    }
}
