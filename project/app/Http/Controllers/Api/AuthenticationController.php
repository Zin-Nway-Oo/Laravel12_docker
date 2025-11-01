<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    public function __construct(private readonly AuthServiceInterface $auth)
    {
    }

    public function register(Request $request)
    {
        $data = [
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'password' => (string) $request->input('password'),
        ];

        $result = $this->auth->register($data);

        return response()->json($result, 200);
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => (string) $request->input('email'),
            'password' => (string) $request->input('password'),
        ];

        try {
            $result = $this->auth->login($credentials);
            return response()->json($result, 200);
        } catch (AuthenticationException) {
            return response()->json(['error' => 'Unauthorised'], 401);
        }
    }
}
