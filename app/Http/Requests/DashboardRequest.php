<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DashboardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
        ];
    }

    public function messages(): array
    {
        return [
            'year.between' => 'Bulan atau tahun tidak valid.',
            'year.integer' => 'Bulan atau tahun tidak valid.',
            'month.between' => 'Bulan atau tahun tidak valid.',
            'month.integer' => 'Bulan atau tahun tidak valid.',
        ];
    }
}
