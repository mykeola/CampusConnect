<?php

declare(strict_types=1);

namespace App\Infrastructure\Contracts;

interface TestingMockProviderInterface
{
    /**
     * Get mock posts.
     *
     * @param int $limit
     * @return array<int, mixed>
     */
    public function getPosts(int $limit = 10): array;

    /**
     * Get single post.
     *
     * @param int $id
     * @return array<string, mixed>
     */
    public function getPost(int $id): array;

    /**
     * Create mock post.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function createPost(array $payload): array;

    /**
     * Update mock post.
     *
     * @param int $id
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function updatePost(int $id, array $payload): array;

    /**
     * Delete mock post.
     *
     * @param int $id
     * @return bool
     */
    public function deletePost(int $id): bool;
}
