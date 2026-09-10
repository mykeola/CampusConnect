<?php

declare(strict_types=1);

namespace App\Modules\Integration\DTOs;

final readonly class CalendarEventData
{
    /**
     * @param string $id
     * @param string $summary
     * @param string|null $description
     * @param string|null $location
     * @param string $start
     * @param string $end
     * @param string|null $htmlLink
     */
    public function __construct(
        public string $id,
        public string $summary,
        public ?string $description,
        public ?string $location,
        public string $start,
        public string $end,
        public ?string $htmlLink = null
    ) {}

    /**
     * Convert DTO to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'summary' => $this->summary,
            'description' => $this->description,
            'location' => $this->location,
            'start' => $this->start,
            'end' => $this->end,
            'html_link' => $this->htmlLink,
        ];
    }
}
