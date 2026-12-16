<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class PesananService
{
    private const RELASI = ['pengguna', 'detailPesanan.layanan.jenisLayanan'];
    private const RELASI_PUBLIK = ['pengguna:id_pengguna,nama_pengguna', 'detailPesanan.layanan.jenisLayanan'];

    public function semua(): Collection
    {
        return Pesanan::with(self::RELASI)
            ->orderByDesc('tgl_pesanan')
            ->orderByDesc('id_pesanan')
            ->get();
    }

    public function detail(Pesanan $pesanan): Pesanan
    {
        return $pesanan->load(self::RELASI);
    }

    public function simpan(array $data): Pesanan
    {
        if (empty($data['kode_pesanan'])) {
            $data['kode_pesanan'] = $this->buatKodeUnik();
        }

        $pesanan = Pesanan::create($data);

        return $pesanan->fresh(self::RELASI);
    }

    public function perbarui(Pesanan $pesanan, array $data): Pesanan
    {
        if ($pesanan->status_pesanan === Pesanan::STATUS_DIBATALKAN) {
            throw ValidationException::withMessages([
                'status_pesanan' => 'Pesanan yang sudah dibatalkan tidak dapat diubah.',
            ]);
        }

        if (($data['status_pesanan'] ?? null) === Pesanan::STATUS_DIBATALKAN) {
            $data['status_pembayaran'] = Pesanan::BAYAR_BELUM;
        }

        $pesanan->update($data);

        return $pesanan->fresh(self::RELASI);
    }

    public function hapus(Pesanan $pesanan): void
    {
        $pesanan->delete();
    }


    public function milikPengguna(int $idPengguna): Collection
    {
        return Pesanan::with(self::RELASI)
            ->where('id_pengguna', $idPengguna)
            ->orderByDesc('tgl_pesanan')
            ->orderByDesc('id_pesanan')
            ->get();
    }

    public function detailMilikPengguna(int $idPengguna, string $idPesanan): Pesanan
    {
        return Pesanan::with(self::RELASI)
            ->where('id_pengguna', $idPengguna)
            ->findOrFail($idPesanan);
    }

    public function riwayat(int $idPengguna, ?int $bulan = null, ?int $tahun = null, bool $publik = false): Collection
    {
        return Pesanan::with($publik ? self::RELASI_PUBLIK : self::RELASI)
            ->where('id_pengguna', $idPengguna)
            ->whereIn('status_pesanan', [Pesanan::STATUS_SELESAI, Pesanan::STATUS_DIBATALKAN])
            ->when($tahun, fn ($q) => $q->whereYear('tgl_pesanan', $tahun))
            ->when($bulan, fn ($q) => $q->whereMonth('tgl_pesanan', $bulan))
            ->orderByDesc('tgl_pesanan')
            ->orderByDesc('id_pesanan')
            ->get();
    }


    public function cariByKode(string $kode): Pesanan
    {
        return Pesanan::with(self::RELASI_PUBLIK)
            ->where('kode_pesanan', $this->normalisasiKode($kode))
            ->firstOrFail();
    }

    /** @return array{pelanggan: array, data: Collection} */
    public function riwayatByKode(string $kode, ?int $bulan = null, ?int $tahun = null): array
    {
        $acuan = $this->cariByKode($kode);

        $pengguna = $acuan->pengguna()->first(['id_pengguna', 'nama_pengguna', 'no_telpon', 'alamat']);

        return [
            'pelanggan' => [
                'nama_pengguna' => $pengguna?->nama_pengguna,
                'no_telpon'     => $pengguna?->no_telpon,
                'alamat'        => $pengguna?->alamat,
            ],
            'data' => $this->riwayat($acuan->id_pengguna, $bulan, $tahun, publik: true),
        ];
    }


    private function normalisasiKode(string $kode): string
    {
        return strtoupper(trim($kode));
    }

    private function buatKodeUnik(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';
            for ($i = 0; $i < 8; $i++) {
                $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
