<?php

declare(strict_types=1);

namespace App\Infrastructure\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponseTrait
{
    /**
     * Return a standardized successful JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @param array<string, mixed> $meta
     * @return JsonResponse
     */
    public function successResponse(
        mixed $data = [],
        string $message = 'Success',
        int $statusCode = Response::HTTP_OK,
        array $meta = []
    ): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a standardized error JSON response.
     *
     * @param string $message
     * @param string $errorCode
     * @param int $statusCode
     * @param array<string, mixed>|null $errors
     * @param string|null $provider
     * @return JsonResponse
     */
    public function errorResponse(
        string $message,
        string $errorCode = 'ERROR',
        int $statusCode = Response::HTTP_BAD_REQUEST,
        ?array $errors = null,
        ?string $provider = null
    ): JsonResponse {
        $errorPayload = [
            'code' => $errorCode,
        ];

        if ($provider !== null) {
            $errorPayload['provider'] = $provider;
        }

        $response = [
            'success' => false,
            'message' => $message,
            'error' => $errorPayload,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}
