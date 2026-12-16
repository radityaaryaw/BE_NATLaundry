<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DetailPesananRequest;
use App\Models\DetailPesanan;
use App\Services\DetailPesananService;
use Illuminate\Http\JsonResponse;

class DetailPesananController extends Controller
{
    public function __construct(private DetailPesananService $detail) {}

    public function index(): JsonResponse
    {
        return $this->success(
            DetailPesanan::with(['pesanan', 'layanan'])->get(),
            'Data detail pesanan berhasil diambil.'
        );
    }

    public function store(DetailPesananRequest $request): JsonResponse
    {
        $detail = $this->detail->tambah($request->validated());

        return $this->created($detail, 'Detail pesanan berhasil ditambahkan.');
    }

    public function show(DetailPesanan $detailPesanan): JsonResponse
    {
        return $this->success($detailPesanan->load(['pesanan', 'layanan']), 'Detail pesanan berhasil diambil.');
    }

    public function update(DetailPesananRequest $request, DetailPesanan $detailPesanan): JsonResponse
    {
        $detail = $this->detail->perbarui($detailPesanan, $request->validated());

        return $this->success($detail, 'Detail pesanan berhasil diperbarui.');
    }

    public function destroy(DetailPesanan $detailPesanan): JsonResponse
    {
        $this->detail->hapus($detailPesanan);

        return $this->success(null, 'Detail pesanan berhasil dihapus.');
    }
}
