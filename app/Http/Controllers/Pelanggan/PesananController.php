<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeriodeRequest;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function __construct(private PesananService $pesanan) {}

    public function index(Request $request): JsonResponse
    {
        return $this->success(
            $this->pesanan->milikPengguna($request->user()->id_pengguna),
            'Daftar pesanan berhasil ditemukan.'
        );
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->success(
            $this->pesanan->detailMilikPengguna($request->user()->id_pengguna, $id),
            'Detail pesanan ditemukan.'
        );
    }

    public function riwayat(PeriodeRequest $request): JsonResponse
    {
        $riwayat = $this->pesanan->riwayat(
            $request->user()->id_pengguna,
            $request->validated('bulan'),
            $request->validated('tahun'),
        );

        return $this->success($riwayat, 'Riwayat pesanan berhasil ditemukan.');
    }
}
