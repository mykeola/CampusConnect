<?php

declare(strict_types=1);

namespace App\Infrastructure\Contracts;

interface SocialProviderInterface
{
    /**
     * Get recent social posts.
     *
     * @param string $query
     * @param int $limit
     * @return array<int, mixed>
     */
    public function getRecentPosts(string $query = 'campus', int $limit = 10): array;
}
