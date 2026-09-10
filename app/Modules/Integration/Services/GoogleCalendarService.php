<?php

declare(strict_types=1);

namespace App\Modules\Integration\Services;

use App\Infrastructure\Contracts\CalendarProviderInterface;
use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Modules\Integration\DTOs\CalendarEventData;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class GoogleCalendarService implements CalendarProviderInterface
{
    private ?string $clientId;
    private ?string $clientSecret;
    private ?string $redirectUri;
    private int $timeout;

    public function __construct()
    {
        $this->clientId = config('services.google.calendar.client_id');
        $this->clientSecret = config('services.google.calendar.client_secret');
        $this->redirectUri = config('services.google.calendar.redirect_uri');
        $this->timeout = (int)config('services.google.calendar.timeout', 10);
    }

    /**
     * Check if Google OAuth is configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Get upcoming calendar events.
     *
     * @param int $maxResults
     * @param string|null $accessToken
     * @return array<int, array<string, mixed>>
     * @throws ExternalServiceException
     */
    public function getUpcomingEvents(int $maxResults = 10, ?string $accessToken = null): array
    {
        if (!$this->isConfigured()) {
            throw new ExternalServiceException(
                'Google Calendar integration is not configured. Please supply GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in environment settings.',
                'PROVIDER_NOT_CONFIGURED',
                'google_calendar',
                Response::HTTP_SERVICE_UNAVAILABLE
            );
        }

        if (empty($accessToken)) {
            throw new ExternalServiceException(
                'OAuth 2.0 user access token is required to access Google Calendar events.',
                'PROVIDER_UNAUTHORIZED',
                'google_calendar',
                Response::HTTP_UNAUTHORIZED
            );
        }

        try {
            $response = Http::baseUrl('https://www.googleapis.com/calendar/v3')
                ->timeout($this->timeout)
                ->acceptJson()
                ->withToken($accessToken)
                ->get('/calendars/primary/events', [
                    'maxResults' => min(50, max(1, $maxResults)),
                    'orderBy' => 'startTime',
                    'singleEvents' => 'true',
                    'timeMin' => now()->toRfc3339String(),
                ]);

            if ($response->status() === Response::HTTP_UNAUTHORIZED) {
                throw new ExternalServiceException(
                    'Invalid or expired Google OAuth access token.',
                    'PROVIDER_UNAUTHORIZED',
                    'google_calendar',
                    Response::HTTP_UNAUTHORIZED
                );
            }

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'Google Calendar service returned an error.',
                    'PROVIDER_UNAVAILABLE',
                    'google_calendar',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            $items = $response->json('items', []);
            $normalized = [];

            foreach ($items as $item) {
                $dto = new CalendarEventData(
                    id: (string)($item['id'] ?? ''),
                    summary: (string)($item['summary'] ?? 'Untitled Event'),
                    description: isset($item['description']) ? (string)$item['description'] : null,
                    location: isset($item['location']) ? (string)$item['location'] : null,
                    start: (string)($item['start']['dateTime'] ?? $item['start']['date'] ?? ''),
                    end: (string)($item['end']['dateTime'] ?? $item['end']['date'] ?? ''),
                    htmlLink: isset($item['htmlLink']) ? (string)$item['htmlLink'] : null
                );
                $normalized[] = $dto->toArray();
            }

            return $normalized;
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Google Calendar communication error: ' . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to reach Google Calendar service.',
                'PROVIDER_TIMEOUT',
                'google_calendar',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }
}
