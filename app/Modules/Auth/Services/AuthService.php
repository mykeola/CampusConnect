<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services;

use App\Modules\User\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final readonly class AuthService
{
    /**
     * Register a new user and generate a Sanctum token.
     *
     * @param array<string, mixed> $data
     * @return array{user: User, token: string}
     */
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $user = User::create([
                'name' => (string)$data['name'],
                'email' => (string)$data['email'],
                'password' => Hash::make((string)$data['password']),
                'role' => (string)($data['role'] ?? 'student'),
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        });
    }

    /**
     * Authenticate user credentials and issue a Sanctum token.
     *
     * @param string $email
     * @param string $password
     * @param string|null $deviceName
     * @return array{user: User, token: string}
     * @throws ValidationException
     */
    public function login(string $email, string $password, ?string $deviceName = null): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials do not match our records.'],
            ]);
        }

        $tokenName = $deviceName ?: 'auth_token';
        $token = $user->createToken($tokenName)->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Revoke current access token for authenticated user.
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void
    {
        $currentAccessToken = $user->currentAccessToken();

        if ($currentAccessToken !== null) {
            $currentAccessToken->delete();
        } else {
            // Revoke all tokens if session or direct token not pinpointed
            $user->tokens()->delete();
        }
    }
}
