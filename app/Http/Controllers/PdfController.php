<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    private const RELASI = ['pengguna', 'detailPesanan.layanan.jenisLayanan'];

    // GET /api/pesanan/kode/{kode}/export-pdf  (publik)
    public function pesanan(string $kode)
    {
        $pesanan = Pesanan::with(self::RELASI)
            ->where('kode_pesanan', strtoupper($kode))
            ->first();

        if (! $pesanan) {
            return response()->json(['success' => false, 'message' => 'Kode pesanan tidak ditemukan.'], 404);
        }

        return Pdf::loadView('pdf.pesanan-pdf', ['pesanan' => $pesanan->toArray()])
            ->download('pesanan-' . $pesanan->kode_pesanan . '.pdf');
    }

    // GET /api/pesanan/kode/{kode}/riwayat/export-pdf?bulan=&tahun=  (publik)
    public function riwayat(Request $request, string $kode)
    {
        $periode = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2000,2100',
        ]);

        $asal = Pesanan::with('pengguna')->where('kode_pesanan', strtoupper($kode))->first();

        if (! $asal) {
            return response()->json(['success' => false, 'message' => 'Kode pesanan tidak ditemukan.'], 404);
        }

        $data = Pesanan::with(self::RELASI)
            ->where('id_pengguna', $asal->id_pengguna)
            ->whereIn('status_pesanan', [Pesanan::STATUS_SELESAI, Pesanan::STATUS_DIBATALKAN])
            ->whereMonth('tgl_pesanan', $periode['bulan'])
            ->whereYear('tgl_pesanan', $periode['tahun'])
            ->orderBy('tgl_pesanan')
            ->get()
            ->toArray();

        return Pdf::loadView('pdf.riwayat-pesanan-pdf', [
            'pelanggan' => [
                'nama_pengguna' => $asal->pengguna->nama_pengguna ?? '-',
                'no_telpon'     => $asal->pengguna->no_telpon ?? '-',
                'alamat'        => $asal->pengguna->alamat ?? '-',
            ],
            'data' => $data,
            'bulan' => (int) $periode['bulan'],
            'tahun' => (int) $periode['tahun'],
        ])->download(sprintf('riwayat-transaksi-%d-%02d.pdf', $periode['tahun'], $periode['bulan']));
    }

    // GET /api/admin/laporan/export-pdf?tanggal_mulai=&tanggal_akhir=  (admin)
    public function laporan(Request $request)
    {
        $mulai = $request->input('tanggal_mulai');
        $akhir = $request->input('tanggal_akhir');

        $semua = Pesanan::with(self::RELASI)
            ->selesai()
            ->when($mulai, fn ($q) => $q->whereDate('tgl_pesanan', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('tgl_pesanan', '<=', $akhir))
            ->orderBy('tgl_pesanan')
            ->get();

        $lunas = $semua->filter(fn ($p) => strcasecmp($p->status_pembayaran, 'Lunas') === 0);

        $ringkasan = [
            'jumlah_pesanan'     => $semua->count(),
            'jumlah_lunas'       => $lunas->count(),
            'jumlah_belum_lunas' => $semua->count() - $lunas->count(),
            'total_pendapatan'   => $lunas->sum('total_harga'),
        ];

        $filter = [
            'tanggal_mulai'     => $mulai,
            'tanggal_akhir'     => $akhir,
            'status_pembayaran' => null,
        ];

        return Pdf::loadView('pdf.laporan-transaksi-pdf', [
            'pesanan'   => $semua->toArray(),
            'filter'    => $filter,
            'ringkasan' => $ringkasan,
        ])->setPaper('a4', 'landscape')->download('laporan-transaksi.pdf');
    }
}
