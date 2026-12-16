<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_jenis' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_jenis.required' => 'Nama jenis layanan wajib diisi.',
            'nama_jenis.string' => 'Nama jenis layanan harus berupa teks.',
            'nama_jenis.max' => 'Nama jenis layanan maksimal 255 karakter.',
        ];
    }
}
