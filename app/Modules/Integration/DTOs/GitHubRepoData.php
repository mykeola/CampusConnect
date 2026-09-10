<?php

declare(strict_types=1);

namespace App\Modules\Integration\DTOs;

final readonly class GitHubRepoData
{
    /**
     * @param int $id
     * @param string $name
     * @param string $fullName
     * @param string|null $description
     * @param string $htmlUrl
     * @param int $stargazersCount
     * @param int $forksCount
     * @param string|null $language
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $fullName,
        public ?string $description,
        public string $htmlUrl,
        public int $stargazersCount,
        public int $forksCount,
        public ?string $language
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
            'name' => $this->name,
            'full_name' => $this->fullName,
            'description' => $this->description,
            'html_url' => $this->htmlUrl,
            'stars' => $this->stargazersCount,
            'forks' => $this->forksCount,
            'language' => $this->language,
        ];
    }
}
