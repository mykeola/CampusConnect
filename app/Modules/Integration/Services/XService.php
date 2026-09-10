<?php

declare(strict_types=1);

namespace App\Modules\Integration\Services;

use App\Infrastructure\Contracts\SocialProviderInterface;
use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Modules\Integration\DTOs\SocialPostData;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class XService implements SocialProviderInterface
{
    private string $baseUrl;
    private ?string $bearerToken;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string)config('services.x.base_url', 'https://api.twitter.com/2');
        $this->bearerToken = config('services.x.bearer_token');
        $this->timeout = (int)config('services.x.timeout', 10);
    }

    /**
     * Check if service has required credentials configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->bearerToken);
    }

    /**
     * Get recent posts from X.
     *
     * @param string $query
     * @param int $limit
     * @return array<int, array<string, mixed>>
     * @throws ExternalServiceException
     */
    public function getRecentPosts(string $query = 'campus', int $limit = 10): array
    {
        if (!$this->isConfigured()) {
            throw new ExternalServiceException(
                'X (Twitter) integration is not configured. Please provide X_BEARER_TOKEN in environment settings.',
                'PROVIDER_NOT_CONFIGURED',
                'x',
                Response::HTTP_SERVICE_UNAVAILABLE
            );
        }

        $cacheKey = "x_posts_" . md5($query) . "_{$limit}";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($query, $limit): array {
            try {
                $response = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->withToken((string)$this->bearerToken)
                    ->get('/tweets/search/recent', [
                        'query' => $query,
                        'max_results' => min(100, max(10, $limit)),
                        'tweet.fields' => 'created_at,public_metrics,author_id',
                    ]);

                if ($response->status() === Response::HTTP_UNAUTHORIZED) {
                    throw new ExternalServiceException(
                        'Invalid or expired X API bearer token.',
                        'PROVIDER_UNAUTHORIZED',
                        'x',
                        Response::HTTP_UNAUTHORIZED
                    );
                }

                if ($response->status() === Response::HTTP_TOO_MANY_REQUESTS) {
                    throw new ExternalServiceException(
                        'X API rate limit exceeded.',
                        'PROVIDER_RATE_LIMITED',
                        'x',
                        Response::HTTP_TOO_MANY_REQUESTS
                    );
                }

                if (!$response->successful()) {
                    throw new ExternalServiceException(
                        'X service returned an error.',
                        'PROVIDER_UNAVAILABLE',
                        'x',
                        Response::HTTP_BAD_GATEWAY
                    );
                }

                $data = $response->json('data', []);
                $normalized = [];

                foreach ($data as $tweet) {
                    $dto = new SocialPostData(
                        id: (string)($tweet['id'] ?? ''),
                        text: (string)($tweet['text'] ?? ''),
                        author: isset($tweet['author_id']) ? (string)$tweet['author_id'] : null,
                        createdAt: isset($tweet['created_at']) ? (string)$tweet['created_at'] : null,
                        metrics: (array)($tweet['public_metrics'] ?? [])
                    );
                    $normalized[] = $dto->toArray();
                }

                return $normalized;
            } catch (ExternalServiceException $e) {
                throw $e;
            } catch (Exception $e) {
                Log::error('X service communication failed: ' . $e->getMessage());
                throw new ExternalServiceException(
                    'Unable to reach X API service.',
                    'PROVIDER_TIMEOUT',
                    'x',
                    Response::HTTP_GATEWAY_TIMEOUT,
                    $e
                );
            }
        });
    }
}
