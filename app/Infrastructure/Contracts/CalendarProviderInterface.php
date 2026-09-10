<?php

declare(strict_types=1);

namespace App\Infrastructure\Contracts;

interface CalendarProviderInterface
{
    /**
     * Get upcoming calendar events.
     *
     * @param int $maxResults
     * @return array<int, mixed>
     */
    public function getUpcomingEvents(int $maxResults = 10): array;
}
