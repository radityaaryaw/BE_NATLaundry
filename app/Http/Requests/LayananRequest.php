<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajib = $this->isMethod('POST') ? ['required'] : ['sometimes', 'required'];

        return [
            'id_jenis' => [...$wajib, 'exists:jenis_layanan,id_jenis'],
            'nama_layanan' => [...$wajib, 'string', 'max:255'],
            'tipe' => [...$wajib, 'string', 'max:255'],
            'satuan' => [...$wajib, 'string', 'max:50'],
            'harga' => [...$wajib, 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_jenis.required' => 'Jenis layanan wajib dipilih.',
            'id_jenis.exists' => 'Jenis layanan tidak ditemukan.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'tipe.required' => 'Tipe layanan wajib diisi.',
            'satuan.required' => 'Satuan layanan wajib diisi.',
            'harga.required' => 'Harga layanan wajib diisi.',
            'harga.numeric' => 'Harga layanan harus berupa angka.',
            'harga.min' => 'Harga layanan tidak boleh kurang dari nol.',
        ];
    }
}
