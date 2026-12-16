<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /** @return array{pengguna: Pengguna, token: string} */
    public function login(string $username, string $password): array
    {
        $pengguna = Pengguna::where('username', $username)->first();

        if (! $pengguna || ! Hash::check($password, $pengguna->password)) {
            throw new ApiException('Username atau password salah.', 401);
        }

        return $this->denganToken($pengguna);
    }

    public function register(array $data): array
    {
        $pengguna = Pengguna::create($data + ['role' => Pengguna::ROLE_PELANGGAN]);

        return $this->denganToken($pengguna);
    }

    public function logout(Pengguna $pengguna): void
    {
        $pengguna->currentAccessToken()?->delete();
    }

    private function denganToken(Pengguna $pengguna): array
    {
        return [
            'pengguna' => $pengguna,
            'token' => $pengguna->createToken('auth_token')->plainTextToken,
        ];
    }
}
