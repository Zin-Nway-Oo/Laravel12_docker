<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface
{
    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function register(array $data): array
    {
        $payload = [
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'password' => Hash::make($data['password'] ?? ''),
        ];

        /** @var User $user */
        $user = $this->users->create($payload);

        $token = $user->createToken('passportToken')->accessToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function login(array $credentials): array
    {
        $email = $credentials['email'] ?? '';
        $password = $credentials['password'] ?? '';

        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            throw new AuthenticationException('Unauthorised');
        }

        /** @var User $user */
        $user = Auth::user();
        $token = $user->createToken('passportToken')->accessToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}

