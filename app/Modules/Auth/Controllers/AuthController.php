<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers;

use App\Infrastructure\Traits\ApiResponseTrait;
use App\Modules\Auth\Requests\LoginRequest;
use App\Modules\Auth\Requests\RegisterRequest;
use App\Modules\Auth\Resources\UserResource;
use App\Modules\Auth\Services\AuthService;
use App\Modules\User\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class AuthController
{
    use ApiResponseTrait;

    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Handle user registration.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return $this->successResponse(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => 'Bearer',
            ],
            message: 'User registered successfully.',
            statusCode: Response::HTTP_CREATED
        );
    }

    /**
     * Handle user authentication.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $result = $this->authService->login(
            email: (string)$validated['email'],
            password: (string)$validated['password'],
            deviceName: isset($validated['device_name']) ? (string)$validated['device_name'] : null
        );

        return $this->successResponse(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => 'Bearer',
            ],
            message: 'Login successful.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Revoke access token.
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->logout($user);

        return $this->successResponse(
            data: [],
            message: 'Successfully logged out.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Retrieve authenticated user profile.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->successResponse(
            data: new UserResource($user),
            message: 'Current authenticated user profile retrieved.',
            statusCode: Response::HTTP_OK
        );
    }
}
