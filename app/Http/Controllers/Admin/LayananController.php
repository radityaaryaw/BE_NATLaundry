<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LayananRequest;
use App\Models\Layanan;
use Illuminate\Http\JsonResponse;

class LayananController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->success(Layanan::with('jenisLayanan')->get(), 'Data layanan berhasil diambil.');
    }

    public function store(LayananRequest $request): JsonResponse
    {
        $layanan = Layanan::create($request->validated());

        return $this->created($layanan->load('jenisLayanan'), 'Layanan berhasil ditambahkan.');
    }

    public function show(Layanan $layanan): JsonResponse
    {
        return $this->success($layanan->load('jenisLayanan'), 'Detail layanan berhasil diambil.');
    }

    public function update(LayananRequest $request, Layanan $layanan): JsonResponse
    {
        $layanan->update($request->validated());

        return $this->success($layanan->fresh('jenisLayanan'), 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): JsonResponse
    {
        $layanan->delete();

        return $this->success(null, 'Layanan berhasil dihapus.');
    }
}
