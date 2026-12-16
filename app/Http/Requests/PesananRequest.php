<?php

namespace App\Http\Requests;

use App\Models\Pesanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Kode dari halaman admin selalu huruf besar
    protected function prepareForValidation(): void
    {
        if ($this->filled('kode_pesanan')) {
            $this->merge(['kode_pesanan' => strtoupper(trim($this->input('kode_pesanan')))]);
        }
    }

    public function rules(): array
    {
        $baru = $this->isMethod('POST');
        $wajib = $baru ? ['required'] : ['sometimes', 'required'];

        $rules = [
            'id_pengguna' => [...$wajib, 'exists:pengguna,id_pengguna'],
            'tgl_pesanan' => [...$wajib, 'date'],
            'status_pesanan' => ['sometimes', 'required', Rule::in([
                Pesanan::STATUS_DIPROSES,
                Pesanan::STATUS_SELESAI,
                Pesanan::STATUS_DIBATALKAN,
            ])],
            'total_harga' => ['sometimes', 'required', 'numeric', 'min:0'],
            'status_pembayaran' => ['sometimes', 'required', Rule::in([Pesanan::BAYAR_BELUM, Pesanan::BAYAR_LUNAS])],
        ];

        // Kode hanya boleh ditentukan saat membuat pesanan. Kosong = dibuat otomatis oleh service.
        if ($baru) {
            $rules['kode_pesanan'] = ['sometimes', 'nullable', 'string', 'size:8', 'unique:pesanan,kode_pesanan'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'kode_pesanan.size' => 'Kode pesanan harus 8 karakter.',
            'kode_pesanan.unique' => 'Kode pesanan sudah dipakai.',
            'id_pengguna.required' => 'Pelanggan wajib dipilih.',
            'id_pengguna.exists' => 'Pelanggan tidak ditemukan.',
            'tgl_pesanan.required' => 'Tanggal pesanan wajib diisi.',
            'tgl_pesanan.date' => 'Format tanggal pesanan tidak valid.',
            'status_pesanan.in' => 'Status pesanan harus Diproses, Selesai, atau Dibatalkan.',
            'total_harga.numeric' => 'Total harga harus berupa angka.',
            'total_harga.min' => 'Total harga tidak boleh kurang dari nol.',
            'status_pembayaran.in' => 'Status pembayaran harus Belum Lunas atau Lunas.',
        ];
    }
}
