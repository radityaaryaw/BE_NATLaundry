<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Layanan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;


class DetailPesananService
{
    public function tambah(array $data): DetailPesanan
    {
        $detail = DB::transaction(function () use ($data) {
            $layanan = Layanan::findOrFail($data['id_layanan']);
            $kuantitas = (float) $data['kuantitas'];

            $detail = DetailPesanan::create([
                'id_pesanan' => $data['id_pesanan'],
                'id_layanan' => $layanan->id_layanan,
                'kuantitas' => $kuantitas,
                'harga_satuan' => (float) $layanan->harga,
                'subtotal' => $this->subtotal($kuantitas, (float) $layanan->harga),
            ]);

            $this->hitungTotalPesanan($detail->id_pesanan);

            return $detail;
        });

        return $detail->load(['pesanan', 'layanan']);
    }

    public function perbarui(DetailPesanan $detail, array $data): DetailPesanan
    {
        DB::transaction(function () use ($detail, $data) {
            $pesananLama = $detail->id_pesanan;
            $idPesanan = $data['id_pesanan'] ?? $detail->id_pesanan;
            $idLayanan = $data['id_layanan'] ?? $detail->id_layanan;
            $kuantitas = (float) ($data['kuantitas'] ?? $detail->kuantitas);

            $harga = $idLayanan == $detail->id_layanan
                ? (float) $detail->harga_satuan
                : (float) Layanan::findOrFail($idLayanan)->harga;

            $detail->update([
                'id_pesanan' => $idPesanan,
                'id_layanan' => $idLayanan,
                'kuantitas' => $kuantitas,
                'harga_satuan' => $harga,
                'subtotal' => $this->subtotal($kuantitas, $harga),
            ]);

            $this->hitungTotalPesanan($pesananLama);

            if ($pesananLama != $idPesanan) {
                $this->hitungTotalPesanan($idPesanan);
            }
        });

        return $detail->fresh(['pesanan', 'layanan']);
    }

    public function hapus(DetailPesanan $detail): void
    {
        DB::transaction(function () use ($detail) {
            $idPesanan = $detail->id_pesanan;

            $detail->delete();

            $this->hitungTotalPesanan($idPesanan);
        });
    }

    private function subtotal(float $kuantitas, float $harga): float
    {
        return round($kuantitas * $harga, 2);
    }

    private function hitungTotalPesanan(int|string $idPesanan): void
    {
        $total = DetailPesanan::where('id_pesanan', $idPesanan)->sum('subtotal');

        Pesanan::whereKey($idPesanan)->update(['total_harga' => $total]);
    }
}
