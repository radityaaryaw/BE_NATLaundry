<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisLayananRequest;
use App\Models\JenisLayanan;
use Illuminate\Http\JsonResponse;

class JenisLayananController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->success(JenisLayanan::with('layanan')->get(), 'Data jenis layanan berhasil diambil.');
    }

    public function store(JenisLayananRequest $request): JsonResponse
    {
        $jenis = JenisLayanan::create($request->validated());

        return $this->created($jenis, 'Jenis layanan berhasil ditambahkan.');
    }

    public function show(JenisLayanan $jenisLayanan): JsonResponse
    {
        return $this->success($jenisLayanan->load('layanan'), 'Detail jenis layanan berhasil diambil.');
    }

    public function update(JenisLayananRequest $request, JenisLayanan $jenisLayanan): JsonResponse
    {
        $jenisLayanan->update($request->validated());

        return $this->success($jenisLayanan->fresh('layanan'), 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(JenisLayanan $jenisLayanan): JsonResponse
    {
        $jenisLayanan->delete();

        return $this->success(null, 'Jenis layanan berhasil dihapus.');
    }
}
