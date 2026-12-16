<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\PenggunaRequest;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pengguna = Pengguna::query()
            ->when($request->query('role'), fn ($q, $role) => $q->where('role', $role))
            ->orderBy('nama_pengguna')
            ->get();

        return $this->success($pengguna, 'Data pengguna berhasil diambil.');
    }

    public function store(PenggunaRequest $request): JsonResponse
    {
        $pengguna = Pengguna::create($request->validated());

        return $this->created($pengguna, 'Pengguna berhasil ditambahkan.');
    }

    public function show(Pengguna $pengguna): JsonResponse
    {
        return $this->success($pengguna, 'Detail pengguna berhasil diambil.');
    }

    public function update(PenggunaRequest $request, Pengguna $pengguna): JsonResponse
    {
        $pengguna->update($request->validated());

        return $this->success($pengguna->fresh(), 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengguna $pengguna): JsonResponse
    {
        if ($pengguna->is($request->user())) {
            throw new ApiException('Anda tidak dapat menghapus akun yang sedang dipakai.', 422);
        }

        $pengguna->delete();

        return $this->success(null, 'Pengguna berhasil dihapus.');
    }
}
