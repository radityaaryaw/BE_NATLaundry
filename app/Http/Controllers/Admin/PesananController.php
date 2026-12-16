<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PesananRequest;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;

class PesananController extends Controller
{
    public function __construct(private PesananService $pesanan) {}

    public function index(): JsonResponse
    {
        return $this->success($this->pesanan->semua(), 'Data pesanan berhasil ditemukan.');
    }

    public function store(PesananRequest $request): JsonResponse
    {
        $pesanan = $this->pesanan->simpan($request->validated());

        return $this->created($pesanan, 'Pesanan berhasil ditambahkan.');
    }

    public function show(Pesanan $pesanan): JsonResponse
    {
        return $this->success($this->pesanan->detail($pesanan), 'Detail pesanan berhasil ditemukan.');
    }

    public function update(PesananRequest $request, Pesanan $pesanan): JsonResponse
    {
        $pesanan = $this->pesanan->perbarui($pesanan, $request->validated());

        return $this->success($pesanan, 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan): JsonResponse
    {
        $this->pesanan->hapus($pesanan);

        return $this->success(null, 'Pesanan berhasil dihapus.');
    }
}
