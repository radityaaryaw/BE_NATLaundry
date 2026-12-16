<?php

namespace App\Services;

use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function ringkasan(int $tahun, int $bulan): array
    {
        return [
            'pesanan_diproses' => Pesanan::diproses()->count(),
            'pelanggan_aktif' => Pengguna::where('role', Pengguna::ROLE_PELANGGAN)->count(),
            // pesanan batal tidak ikut dihitung
            'total_pendapatan' => (float) Pesanan::lunas()->bukanBatal()->sum('total_harga'),
            'pendapatan_bulanan' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total' => (float) Pesanan::lunas()
                    ->bukanBatal()
                    ->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->sum('total_harga'),
            ],
        ];
    }

    public function pesananDiproses(int $perPage = 10): LengthAwarePaginator
    {
        return Pesanan::with('pengguna:id_pengguna,nama_pengguna')
            ->select([
                'id_pesanan', 'kode_pesanan', 'id_pengguna', 'tgl_pesanan',
                'created_at', 'status_pesanan', 'total_harga', 'status_pembayaran',
            ])
            ->diproses()
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->paginate($perPage);
    }

    public function grafikPenjualan(array $filter): array
    {
        return $this->grafik(
            Pesanan::lunas()->bukanBatal(),
            'SUM(total_harga)',
            'total',
            fn ($nilai) => (float) $nilai,
            $filter
        );
    }

    public function grafikPelangganBaru(array $filter): array
    {
        return $this->grafik(
            Pengguna::where('role', Pengguna::ROLE_PELANGGAN),
            'COUNT(*)',
            'total_pelanggan',
            fn ($nilai) => (int) $nilai,
            $filter
        );
    }

    private function grafik(Builder $query, string $agregat, string $namaNilai, callable $cast, array $filter): array
    {
        $mode = $filter['mode'];

        [$label, $periode, $kunci] = match ($mode) {
            'tahun' => ['tahun', $this->bagianTanggal('year'), range((int) $filter['start_year'], (int) $filter['end_year'])],
            'bulan' => ['bulan', $this->bagianTanggal('month'), range(1, 12)],
            'minggu' => ['minggu', $this->bagianMinggu(), range(1, 5)],
        };

        match ($mode) {
            'tahun' => $query->whereBetween('created_at', [
                $filter['start_year'] . '-01-01 00:00:00',
                $filter['end_year'] . '-12-31 23:59:59',
            ]),
            'bulan' => $query->whereYear('created_at', $filter['year']),
            'minggu' => $query
                ->whereYear('created_at', $filter['year'])
                ->whereMonth('created_at', $filter['month']),
        };

        $hasil = $query
            ->selectRaw("$periode as periode, $agregat as nilai")
            ->groupByRaw($periode)
            ->pluck('nilai', 'periode');

        return [
            'mode' => $mode,
            'filter' => [
                'start_year' => $filter['start_year'] ?? null,
                'end_year' => $filter['end_year'] ?? null,
                'year' => $filter['year'] ?? null,
                'month' => $filter['month'] ?? null,
            ],
            'data' => collect($kunci)
                ->map(fn ($k) => [$label => $k, $namaNilai => $cast($hasil->get($k, 0))])
                ->all(),
        ];
    }

    private function bagianTanggal(string $unit): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('" . ['year' => '%Y', 'month' => '%m', 'day' => '%d'][$unit] . "', created_at) AS INTEGER)",
            'pgsql' => 'CAST(EXTRACT(' . strtoupper($unit) . ' FROM created_at) AS INTEGER)',
            default => strtoupper($unit) . '(created_at)',
        };
    }

    private function bagianMinggu(): string
    {
        $hari = $this->bagianTanggal('day');

        return match (DB::connection()->getDriverName()) {
            'sqlite' => "MIN(5, (($hari - 1) / 7) + 1)",
            'pgsql' => "LEAST(5, (($hari - 1) / 7) + 1)",
            default => "LEAST(5, (($hari - 1) DIV 7) + 1)",
        };
    }
}
