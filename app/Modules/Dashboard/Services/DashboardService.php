<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Services;

use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Modules\Announcement\Resources\AnnouncementResource;
use App\Modules\Announcement\Services\AnnouncementService;
use App\Modules\Event\Resources\EventResource;
use App\Modules\Event\Services\EventService;
use App\Modules\Integration\Services\GitHubService;
use App\Modules\Integration\Services\GoogleCalendarService;
use App\Modules\Integration\Services\OpenMeteoService;
use App\Modules\Integration\Services\XService;
use Exception;
use Illuminate\Support\Facades\Log;

final readonly class DashboardService
{
    public function __construct(
        private EventService $eventService,
        private AnnouncementService $announcementService,
        private OpenMeteoService $weatherService,
        private GitHubService $gitHubService,
        private XService $xService,
        private GoogleCalendarService $calendarService
    ) {}

    /**
     * Aggregate internal campus information and external third-party services.
     *
     * @param float|null $latitude
     * @param float|null $longitude
     * @return array{data: array<string, mixed>, meta: array<string, mixed>}
     */
    public function getAggregatedDashboard(?float $latitude = null, ?float $longitude = null): array
    {
        $providerStatus = [
            'database' => 'available',
            'weather' => 'unavailable',
            'github' => 'unavailable',
            'x' => 'unavailable',
            'google_calendar' => 'not_configured',
        ];

        // 1. Internal Upcoming Events
        $events = $this->eventService->getUpcomingEvents(5);
        $eventsData = EventResource::collection($events)->resolve();

        // 2. Internal Recent Announcements
        $announcements = $this->announcementService->getRecentAnnouncements(5);
        $announcementsData = AnnouncementResource::collection($announcements)->resolve();

        // 3. Weather Integration (Open-Meteo)
        $weatherData = null;
        try {
            $lat = $latitude ?? (float)config('services.open_meteo.campus_latitude', 6.5244);
            $lon = $longitude ?? (float)config('services.open_meteo.campus_longitude', 3.3792);
            $weather = $this->weatherService->getCurrentWeather($lat, $lon);
            $weatherData = $weather->toArray();
            $providerStatus['weather'] = 'available';
        } catch (Exception $e) {
            Log::warning('Dashboard weather aggregation failed: ' . $e->getMessage());
            $weatherData = [
                'status' => 'unavailable',
                'message' => 'Weather service is temporarily unavailable.',
            ];
            $providerStatus['weather'] = 'unavailable';
        }

        // 4. Developer Resources (GitHub)
        $developerResources = [];
        try {
            $developerResources = $this->gitHubService->getRepositories('laravel campus', 5);
            $providerStatus['github'] = 'available';
        } catch (Exception $e) {
            Log::warning('Dashboard GitHub aggregation failed: ' . $e->getMessage());
            $providerStatus['github'] = 'unavailable';
        }

        // 5. Social Updates (X / Twitter)
        $socialUpdates = [];
        if (!$this->xService->isConfigured()) {
            $providerStatus['x'] = 'not_configured';
        } else {
            try {
                $socialUpdates = $this->xService->getRecentPosts('campus', 5);
                $providerStatus['x'] = 'available';
            } catch (Exception $e) {
                Log::warning('Dashboard X aggregation failed: ' . $e->getMessage());
                $providerStatus['x'] = 'unavailable';
            }
        }

        // 6. Calendar Events (Google Calendar)
        $calendarEvents = [];
        if (!$this->calendarService->isConfigured()) {
            $providerStatus['google_calendar'] = 'not_configured';
        } else {
            try {
                $calendarEvents = $this->calendarService->getUpcomingEvents(5);
                $providerStatus['google_calendar'] = 'available';
            } catch (Exception $e) {
                Log::warning('Dashboard Google Calendar aggregation failed: ' . $e->getMessage());
                $providerStatus['google_calendar'] = 'unavailable';
            }
        }

        return [
            'data' => [
                'announcements' => $announcementsData,
                'upcoming_events' => $eventsData,
                'weather' => $weatherData,
                'developer_resources' => $developerResources,
                'social_updates' => $socialUpdates,
                'calendar_events' => $calendarEvents,
            ],
            'meta' => [
                'aggregated_at' => now()->toISOString(),
                'providers' => $providerStatus,
            ],
        ];
    }
}
