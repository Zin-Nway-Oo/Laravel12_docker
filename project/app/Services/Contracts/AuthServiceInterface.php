<?php

namespace App\Services\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Register a new user and return the user and access token.
     * @param array{name:string,email:string,password:string} $data
     * @return array{user:User, token:string}
     */
    public function register(array $data): array;

    /**
     * Attempt to authenticate and return the user and access token.
     * @param array{email:string,password:string} $credentials
     * @return array{user:User, token:string}
     */
    public function login(array $credentials): array;
}

