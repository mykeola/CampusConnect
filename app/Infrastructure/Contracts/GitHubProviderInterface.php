<?php

declare(strict_types=1);

namespace App\Infrastructure\Contracts;

interface GitHubProviderInterface
{
    /**
     * Get public repositories for an organization or topic.
     *
     * @param string $query
     * @param int $perPage
     * @return array<int, mixed>
     */
    public function getRepositories(string $query = 'laravel', int $perPage = 10): array;

    /**
     * Get a public user profile.
     *
     * @param string $username
     * @return array<string, mixed>
     */
    public function getUserProfile(string $username): array;
}
