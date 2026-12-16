<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajib = $this->isMethod('POST') ? ['required'] : ['sometimes', 'required'];

        return [
            'id_pesanan' => [...$wajib, 'exists:pesanan,id_pesanan'],
            'id_layanan' => [...$wajib, 'exists:layanan,id_layanan'],
            'kuantitas' => [...$wajib, 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_pesanan.required' => 'Pesanan wajib dipilih.',
            'id_pesanan.exists' => 'Pesanan tidak ditemukan.',
            'id_layanan.required' => 'Layanan wajib dipilih.',
            'id_layanan.exists' => 'Layanan tidak ditemukan.',
            'kuantitas.required' => 'Kuantitas wajib diisi.',
            'kuantitas.numeric' => 'Kuantitas harus berupa angka.',
            'kuantitas.gt' => 'Kuantitas harus lebih dari nol.',
        ];
    }
}
