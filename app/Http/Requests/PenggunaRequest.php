<?php

namespace App\Http\Requests;

use App\Models\Pengguna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajib = $this->isMethod('POST') ? ['required'] : ['sometimes', 'required'];

        return [
            'nama_pengguna' => [...$wajib, 'string', 'max:255'],
            'username' => [
                ...$wajib, 'string', 'max:255',
                Rule::unique('pengguna', 'username')->ignore($this->route('pengguna')),
            ],
            'password' => [...$wajib, 'string', 'min:8'],
            'no_telpon' => [...$wajib, 'string', 'max:20'],
            'alamat' => [...$wajib, 'string'],
            'role' => [...$wajib, Rule::in([Pengguna::ROLE_ADMIN, Pengguna::ROLE_PELANGGAN])],
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.in' => 'Role harus admin atau pelanggan.',
        ];
    }
}
