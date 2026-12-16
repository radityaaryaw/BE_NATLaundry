<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashboardRequest;
use App\Http\Requests\GrafikRequest;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(DashboardRequest $request): JsonResponse
    {
        $data = $this->dashboard->ringkasan(
            (int) $request->validated('year', now()->year),
            (int) $request->validated('month', now()->month),
        );

        return $this->success($data, 'Ringkasan dashboard berhasil diambil.');
    }

    public function grafikPenjualan(GrafikRequest $request): JsonResponse
    {
        $grafik = $this->dashboard->grafikPenjualan($request->validated());

        return $this->success($grafik['data'], 'Grafik penjualan berhasil diambil.', 200, [
            'mode' => $grafik['mode'],
            'filter' => $grafik['filter'],
        ]);
    }

    public function grafikPelangganBaru(GrafikRequest $request): JsonResponse
    {
        $grafik = $this->dashboard->grafikPelangganBaru($request->validated());

        return $this->success($grafik['data'], 'Grafik pelanggan baru berhasil diambil.', 200, [
            'mode' => $grafik['mode'],
            'filter' => $grafik['filter'],
        ]);
    }

    public function pesananDiproses(): JsonResponse
    {
        return $this->paginated(
            $this->dashboard->pesananDiproses(),
            'Daftar pesanan diproses berhasil diambil.'
        );
    }
}
