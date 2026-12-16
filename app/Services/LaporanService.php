<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class LaporanService
{
    public function ringkasan(array $filter): array
    {
        $hasil = $this->query($filter)
            ->setEagerLoads([])
            ->selectRaw('COUNT(*) as jumlah_pesanan')
            ->selectRaw("SUM(CASE WHEN status_pembayaran = 'Lunas' THEN total_harga ELSE 0 END) as total_pendapatan")
            ->selectRaw("SUM(CASE WHEN status_pembayaran = 'Lunas' THEN 1 ELSE 0 END) as jumlah_lunas")
            ->selectRaw("SUM(CASE WHEN status_pembayaran = 'Belum Lunas' THEN 1 ELSE 0 END) as jumlah_belum_lunas")
            ->first();

        return [
            'jumlah_pesanan' => (int) $hasil->jumlah_pesanan,
            'total_pendapatan' => (float) ($hasil->total_pendapatan ?? 0),
            'jumlah_lunas' => (int) $hasil->jumlah_lunas,
            'jumlah_belum_lunas' => (int) $hasil->jumlah_belum_lunas,
        ];
    }

    public function halaman(array $filter, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query($filter)
            ->orderByDesc('tgl_pesanan')
            ->orderByDesc('id_pesanan')
            ->paginate($perPage);
    }

    public function semua(array $filter): Collection
    {
        return $this->query($filter)
            ->orderBy('tgl_pesanan')
            ->orderBy('id_pesanan')
            ->get();
    }

    public function filterAktif(array $filter): array
    {
        return [
            'tanggal_mulai' => $filter['tanggal_mulai'] ?? null,
            'tanggal_akhir' => $filter['tanggal_akhir'] ?? null,
            'status_pembayaran' => $filter['status_pembayaran'] ?? null,
        ];
    }

    private function query(array $filter): Builder
    {
        return Pesanan::with([
            'pengguna:id_pengguna,nama_pengguna',
            'detailPesanan.layanan.jenisLayanan',
        ])
            ->selesai()
            ->when($filter['tanggal_mulai'] ?? null, fn ($q, $v) => $q->whereDate('tgl_pesanan', '>=', $v))
            ->when($filter['tanggal_akhir'] ?? null, fn ($q, $v) => $q->whereDate('tgl_pesanan', '<=', $v))
            ->when($filter['status_pembayaran'] ?? null, fn ($q, $v) => $q->where('status_pembayaran', $v));
    }
}
