<?php

declare(strict_types=1);

namespace App\Modules\Integration\Services;

use App\Infrastructure\Contracts\TestingMockProviderInterface;
use App\Infrastructure\Exceptions\ExternalServiceException;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class JsonPlaceholderService implements TestingMockProviderInterface
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string)config('services.jsonplaceholder.base_url', 'https://jsonplaceholder.typicode.com');
        $this->timeout = (int)config('services.jsonplaceholder.timeout', 10);
    }

    /**
     * Get mock posts.
     *
     * @param int $limit
     * @return array<int, mixed>
     * @throws ExternalServiceException
     */
    public function getPosts(int $limit = 10): array
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->get('/posts', [
                    '_limit' => min(50, max(1, $limit)),
                ]);

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'JSONPlaceholder service returned an error.',
                    'PROVIDER_UNAVAILABLE',
                    'jsonplaceholder',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            return (array)$response->json();
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('JSONPlaceholder fetch posts failed: ' . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to reach JSONPlaceholder testing service.',
                'PROVIDER_TIMEOUT',
                'jsonplaceholder',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }

    /**
     * Get single mock post.
     *
     * @param int $id
     * @return array<string, mixed>
     * @throws ExternalServiceException
     */
    public function getPost(int $id): array
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->get("/posts/{$id}");

            if ($response->status() === Response::HTTP_NOT_FOUND) {
                throw new ExternalServiceException(
                    "Post with ID {$id} was not found on JSONPlaceholder.",
                    'PROVIDER_RESOURCE_NOT_FOUND',
                    'jsonplaceholder',
                    Response::HTTP_NOT_FOUND
                );
            }

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'JSONPlaceholder service returned an error.',
                    'PROVIDER_UNAVAILABLE',
                    'jsonplaceholder',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            return (array)$response->json();
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error("JSONPlaceholder fetch post {$id} failed: " . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to reach JSONPlaceholder testing service.',
                'PROVIDER_TIMEOUT',
                'jsonplaceholder',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }

    /**
     * Simulate creating a post (mock service).
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     * @throws ExternalServiceException
     */
    public function createPost(array $payload): array
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->post('/posts', $payload);

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'JSONPlaceholder post creation failed.',
                    'PROVIDER_MUTATION_FAILED',
                    'jsonplaceholder',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            $result = (array)$response->json();
            $result['_simulated'] = true;
            $result['_note'] = 'JSONPlaceholder simulates mutations without persisting records.';

            return $result;
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('JSONPlaceholder create post failed: ' . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to communicate with JSONPlaceholder.',
                'PROVIDER_TIMEOUT',
                'jsonplaceholder',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }

    /**
     * Simulate updating a post.
     *
     * @param int $id
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     * @throws ExternalServiceException
     */
    public function updatePost(int $id, array $payload): array
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->patch("/posts/{$id}", $payload);

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'JSONPlaceholder post update failed.',
                    'PROVIDER_MUTATION_FAILED',
                    'jsonplaceholder',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            $result = (array)$response->json();
            $result['_simulated'] = true;
            $result['_note'] = 'JSONPlaceholder simulates mutations without persisting records.';

            return $result;
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error("JSONPlaceholder update post {$id} failed: " . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to communicate with JSONPlaceholder.',
                'PROVIDER_TIMEOUT',
                'jsonplaceholder',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }

    /**
     * Simulate deleting a post.
     *
     * @param int $id
     * @return bool
     * @throws ExternalServiceException
     */
    public function deletePost(int $id): bool
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->delete("/posts/{$id}");

            if (!$response->successful()) {
                throw new ExternalServiceException(
                    'JSONPlaceholder post deletion failed.',
                    'PROVIDER_MUTATION_FAILED',
                    'jsonplaceholder',
                    Response::HTTP_BAD_GATEWAY
                );
            }

            return true;
        } catch (ExternalServiceException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error("JSONPlaceholder delete post {$id} failed: " . $e->getMessage());
            throw new ExternalServiceException(
                'Unable to communicate with JSONPlaceholder.',
                'PROVIDER_TIMEOUT',
                'jsonplaceholder',
                Response::HTTP_GATEWAY_TIMEOUT,
                $e
            );
        }
    }
}
