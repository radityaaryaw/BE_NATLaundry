<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $hasil = $this->auth->login(
            $request->validated('username'),
            $request->validated('password'),
        );

        return $this->success($hasil, 'Login berhasil.');
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $hasil = $this->auth->register($request->safe()->except('password_confirmation'));

        return $this->created($hasil, 'Registrasi berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success(['pengguna' => $request->user()], 'Data pengguna berhasil diambil.');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->auth->logout($request->user());

        return $this->success(null, 'Logout berhasil.');
    }
}
