<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeriodeRequest;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;

class CekPesananController extends Controller
{
    public function __construct(private PesananService $pesanan) {}

    public function show(string $kode): JsonResponse
    {
        return $this->success($this->pesanan->cariByKode($kode), 'Pesanan ditemukan.');
    }

    public function riwayat(PeriodeRequest $request, string $kode): JsonResponse
    {
        $hasil = $this->pesanan->riwayatByKode(
            $kode,
            $request->validated('bulan'),
            $request->validated('tahun'),
        );

        return $this->success($hasil['data'], 'Riwayat pesanan berhasil ditemukan.', 200, [
            'pelanggan' => $hasil['pelanggan'],
        ]);
    }
}
