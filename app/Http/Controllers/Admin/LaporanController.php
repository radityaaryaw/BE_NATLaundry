<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanFilterRequest;
use App\Services\LaporanService;
use Illuminate\Http\JsonResponse;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $laporan) {}

    public function index(LaporanFilterRequest $request): JsonResponse
    {
        $filter = $request->validated();

        return $this->paginated(
            $this->laporan->halaman($filter, $filter['per_page'] ?? 10),
            'Laporan transaksi berhasil diambil.',
            [
                'filter' => $this->laporan->filterAktif($filter),
                'ringkasan' => $this->laporan->ringkasan($filter),
            ]
        );
    }

    public function semua(LaporanFilterRequest $request): JsonResponse
    {
        $filter = $request->validated();

        return $this->success(
            $this->laporan->semua($filter),
            'Data laporan transaksi berhasil diambil.',
            200,
            [
                'filter' => $this->laporan->filterAktif($filter),
                'ringkasan' => $this->laporan->ringkasan($filter),
            ]
        );
    }
}
