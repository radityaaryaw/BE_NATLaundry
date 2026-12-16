<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GrafikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'mode' => $this->query('mode') ?: 'bulan',
            'year' => $this->query('year') ?: now()->year,
        ]);
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', 'in:tahun,bulan,minggu'],
            'start_year' => ['required_if:mode,tahun', 'integer', 'min:2000', 'max:2100'],
            'end_year' => ['required_if:mode,tahun', 'integer', 'min:2000', 'max:2100', 'gte:start_year'],
            'year' => ['required_if:mode,bulan,minggu', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required_if:mode,minggu', 'integer', 'between:1,12'],
        ];
    }

    public function messages(): array
    {
        return [
            'end_year.gte' => 'Tahun awal tidak boleh melebihi tahun akhir.',
        ];
    }
}
