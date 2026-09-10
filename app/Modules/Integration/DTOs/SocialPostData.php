<?php

declare(strict_types=1);

namespace App\Modules\Integration\DTOs;

final readonly class SocialPostData
{
    /**
     * @param string $id
     * @param string $text
     * @param string|null $author
     * @param string|null $createdAt
     * @param array<string, int> $metrics
     */
    public function __construct(
        public string $id,
        public string $text,
        public ?string $author = null,
        public ?string $createdAt = null,
        public array $metrics = []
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
            'text' => $this->text,
            'author' => $this->author,
            'created_at' => $this->createdAt,
            'metrics' => $this->metrics,
        ];
    }
}
