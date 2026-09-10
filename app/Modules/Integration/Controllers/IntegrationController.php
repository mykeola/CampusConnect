<?php

declare(strict_types=1);

namespace App\Modules\Integration\Controllers;

use App\Infrastructure\Exceptions\ExternalServiceException;
use App\Infrastructure\Traits\ApiResponseTrait;
use App\Modules\Integration\Requests\CreateJsonPlaceholderPostRequest;
use App\Modules\Integration\Requests\UpdateJsonPlaceholderPostRequest;
use App\Modules\Integration\Services\GitHubService;
use App\Modules\Integration\Services\GoogleCalendarService;
use App\Modules\Integration\Services\JsonPlaceholderService;
use App\Modules\Integration\Services\OpenMeteoService;
use App\Modules\Integration\Services\XService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class IntegrationController
{
    use ApiResponseTrait;

    public function __construct(
        private GitHubService $gitHubService,
        private OpenMeteoService $weatherService,
        private JsonPlaceholderService $jsonPlaceholderService,
        private XService $xService,
        private GoogleCalendarService $googleCalendarService
    ) {}

    /**
     * Get GitHub public repositories.
     */
    public function getGitHubRepositories(Request $request): JsonResponse
    {
        $query = (string)$request->query('query', 'laravel');
        $perPage = (int)$request->query('per_page', 10);

        try {
            $repositories = $this->gitHubService->getRepositories($query, $perPage);

            return $this->successResponse(
                data: $repositories,
                message: 'GitHub repositories retrieved successfully.',
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'github',
                    'query' => $query,
                    'count' => count($repositories),
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get GitHub public user profile.
     */
    public function getGitHubUser(string $username): JsonResponse
    {
        try {
            $user = $this->gitHubService->getUserProfile($username);

            return $this->successResponse(
                data: $user,
                message: "GitHub profile for '{$username}' retrieved successfully.",
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'github',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get campus weather from Open-Meteo.
     */
    public function getWeather(Request $request): JsonResponse
    {
        $lat = $request->query('latitude') !== null
            ? (float)$request->query('latitude')
            : (float)config('services.open_meteo.campus_latitude', 6.5244);

        $lon = $request->query('longitude') !== null
            ? (float)$request->query('longitude')
            : (float)config('services.open_meteo.campus_longitude', 3.3792);

        try {
            $weather = $this->weatherService->getCurrentWeather($lat, $lon);

            return $this->successResponse(
                data: $weather->toArray(),
                message: 'Weather information retrieved successfully.',
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'open_meteo',
                    'source' => 'https://open-meteo.com',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get recent social posts from X.
     */
    public function getXPosts(Request $request): JsonResponse
    {
        $query = (string)$request->query('query', 'campus');
        $limit = (int)$request->query('limit', 10);

        try {
            $posts = $this->xService->getRecentPosts($query, $limit);

            return $this->successResponse(
                data: $posts,
                message: 'X posts retrieved successfully.',
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'x',
                    'query' => $query,
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get Google Calendar events.
     */
    public function getGoogleCalendarEvents(Request $request): JsonResponse
    {
        $maxResults = (int)$request->query('max_results', 10);
        $accessToken = $request->bearerToken() ?: (string)$request->header('X-Google-Access-Token');

        try {
            $events = $this->googleCalendarService->getUpcomingEvents($maxResults, $accessToken);

            return $this->successResponse(
                data: $events,
                message: 'Google Calendar events retrieved successfully.',
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'google_calendar',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get JSONPlaceholder posts.
     */
    public function getJsonPlaceholderPosts(Request $request): JsonResponse
    {
        $limit = (int)$request->query('limit', 10);

        try {
            $posts = $this->jsonPlaceholderService->getPosts($limit);

            return $this->successResponse(
                data: $posts,
                message: 'JSONPlaceholder posts retrieved successfully.',
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'jsonplaceholder',
                    'count' => count($posts),
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Get single JSONPlaceholder post.
     */
    public function getJsonPlaceholderPost(int $id): JsonResponse
    {
        try {
            $post = $this->jsonPlaceholderService->getPost($id);

            return $this->successResponse(
                data: $post,
                message: "Post #{$id} retrieved successfully from JSONPlaceholder.",
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'jsonplaceholder',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Create mock post on JSONPlaceholder.
     */
    public function createJsonPlaceholderPost(CreateJsonPlaceholderPostRequest $request): JsonResponse
    {
        try {
            $result = $this->jsonPlaceholderService->createPost($request->validated());

            return $this->successResponse(
                data: $result,
                message: 'JSONPlaceholder mock post created.',
                statusCode: Response::HTTP_CREATED,
                meta: [
                    'provider' => 'jsonplaceholder',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Update mock post on JSONPlaceholder.
     */
    public function updateJsonPlaceholderPost(UpdateJsonPlaceholderPostRequest $request, int $id): JsonResponse
    {
        try {
            $result = $this->jsonPlaceholderService->updatePost($id, $request->validated());

            return $this->successResponse(
                data: $result,
                message: "JSONPlaceholder mock post #{$id} updated.",
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'jsonplaceholder',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }

    /**
     * Delete mock post on JSONPlaceholder.
     */
    public function deleteJsonPlaceholderPost(int $id): JsonResponse
    {
        try {
            $this->jsonPlaceholderService->deletePost($id);

            return $this->successResponse(
                data: [
                    'id' => $id,
                    '_simulated' => true,
                ],
                message: "JSONPlaceholder mock post #{$id} deleted successfully.",
                statusCode: Response::HTTP_OK,
                meta: [
                    'provider' => 'jsonplaceholder',
                ]
            );
        } catch (ExternalServiceException $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                errorCode: $e->getErrorCode(),
                statusCode: $e->getStatusCode(),
                provider: $e->getProvider()
            );
        }
    }
}
