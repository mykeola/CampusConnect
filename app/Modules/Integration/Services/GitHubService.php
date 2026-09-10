<?php

declare(strict_types=1);

namespace App\Modules\Integration\Services;

use App\Infrastructure\Contracts\GitHubProviderInterface;
use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Modules\Integration\DTOs\GitHubRepoData;
use App\Modules\Integration\DTOs\GitHubUserData;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class GitHubService implements GitHubProviderInterface
{
    private string $baseUrl;
    private ?string $token;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string)config('services.github.base_url', 'https://api.github.com');
        $this->token = config('services.github.token');
        $this->timeout = (int)config('services.github.timeout', 10);
    }

    /**
     * Get public repositories matching query.
     *
     * @param string $query
     * @param int $perPage
     * @return array<int, array<string, mixed>>
     * @throws ExternalServiceException
     */
    public function getRepositories(string $query = 'laravel', int $perPage = 10): array
    {
        $cacheKey = "github_repos_{$query}_{$perPage}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($query, $perPage): array {
            try {
                $client = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->withHeaders([
                        'User-Agent' => 'CampusConnect-API-Gateway',
                    ]);

                if (!empty($this->token)) {
                    $client = $client->withToken($this->token);
                }

                $response = $client->get('/search/repositories', [
                    'q' => $query,
                    'sort' => 'stars',
                    'order' => 'desc',
                    'per_page' => min(30, max(1, $perPage)),
                ]);

                if ($response->status() === Response::HTTP_FORBIDDEN || $response->status() === Response::HTTP_TOO_MANY_REQUESTS) {
                    Log::warning('GitHub API rate limit exceeded.');
                    throw new ExternalServiceException(
                        'GitHub API rate limit reached. Please configure a personal access token.',
                        'PROVIDER_RATE_LIMITED',
                        'github',
                        Response::HTTP_TOO_MANY_REQUESTS
                    );
                }

                if (!$response->successful()) {
                    Log::error('GitHub API error', ['status' => $response->status(), 'body' => $response->body()]);
                    throw new ExternalServiceException(
                        'GitHub service returned an error.',
                        'PROVIDER_UNAVAILABLE',
                        'github',
                        Response::HTTP_BAD_GATEWAY
                    );
                }

                $items = $response->json('items', []);
                $normalized = [];

                foreach ($items as $item) {
                    $dto = new GitHubRepoData(
                        id: (int)($item['id'] ?? 0),
                        name: (string)($item['name'] ?? ''),
                        fullName: (string)($item['full_name'] ?? ''),
                        description: isset($item['description']) ? (string)$item['description'] : null,
                        htmlUrl: (string)($item['html_url'] ?? ''),
                        stargazersCount: (int)($item['stargazers_count'] ?? 0),
                        forksCount: (int)($item['forks_count'] ?? 0),
                        language: isset($item['language']) ? (string)$item['language'] : null,
                    );
                    $normalized[] = $dto->toArray();
                }

                return $normalized;
            } catch (ExternalServiceException $e) {
                throw $e;
            } catch (Exception $e) {
                Log::error('GitHub service connection failed: ' . $e->getMessage());
                throw new ExternalServiceException(
                    'Unable to reach GitHub API service.',
                    'PROVIDER_TIMEOUT',
                    'github',
                    Response::HTTP_GATEWAY_TIMEOUT,
                    $e
                );
            }
        });
    }

    /**
     * Get a public user profile.
     *
     * @param string $username
     * @return array<string, mixed>
     * @throws ExternalServiceException
     */
    public function getUserProfile(string $username): array
    {
        $cacheKey = "github_user_{$username}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($username): array {
            try {
                $client = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->withHeaders([
                        'User-Agent' => 'CampusConnect-API-Gateway',
                    ]);

                if (!empty($this->token)) {
                    $client = $client->withToken($this->token);
                }

                $response = $client->get("/users/{$username}");

                if ($response->status() === Response::HTTP_NOT_FOUND) {
                    throw new ExternalServiceException(
                        "GitHub user '{$username}' not found.",
                        'PROVIDER_RESOURCE_NOT_FOUND',
                        'github',
                        Response::HTTP_NOT_FOUND
                    );
                }

                if (!$response->successful()) {
                    throw new ExternalServiceException(
                        'GitHub service returned an error.',
                        'PROVIDER_UNAVAILABLE',
                        'github',
                        Response::HTTP_BAD_GATEWAY
                    );
                }

                $data = $response->json();
                $dto = new GitHubUserData(
                    id: (int)($data['id'] ?? 0),
                    login: (string)($data['login'] ?? ''),
                    name: isset($data['name']) ? (string)$data['name'] : null,
                    bio: isset($data['bio']) ? (string)$data['bio'] : null,
                    avatarUrl: (string)($data['avatar_url'] ?? ''),
                    htmlUrl: (string)($data['html_url'] ?? ''),
                    publicRepos: (int)($data['public_repos'] ?? 0),
                    followers: (int)($data['followers'] ?? 0),
                    following: (int)($data['following'] ?? 0),
                );

                return $dto->toArray();
            } catch (ExternalServiceException $e) {
                throw $e;
            } catch (Exception $e) {
                Log::error('GitHub user fetch failed: ' . $e->getMessage());
                throw new ExternalServiceException(
                    'Unable to reach GitHub API service.',
                    'PROVIDER_TIMEOUT',
                    'github',
                    Response::HTTP_GATEWAY_TIMEOUT,
                    $e
                );
            }
        });
    }
}
