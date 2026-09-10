<?php

declare(strict_types=1);

namespace App\Modules\Integration\DTOs;

final readonly class GitHubUserData
{
    /**
     * @param int $id
     * @param string $login
     * @param string|null $name
     * @param string|null $bio
     * @param string $avatarUrl
     * @param string $htmlUrl
     * @param int $publicRepos
     * @param int $followers
     * @param int $following
     */
    public function __construct(
        public int $id,
        public string $login,
        public ?string $name,
        public ?string $bio,
        public string $avatarUrl,
        public string $htmlUrl,
        public int $publicRepos,
        public int $followers,
        public int $following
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
            'login' => $this->login,
            'name' => $this->name,
            'bio' => $this->bio,
            'avatar_url' => $this->avatarUrl,
            'html_url' => $this->htmlUrl,
            'public_repos' => $this->publicRepos,
            'followers' => $this->followers,
            'following' => $this->following,
        ];
    }
}
