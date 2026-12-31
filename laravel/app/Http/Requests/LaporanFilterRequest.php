<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'periode_awal' => ['nullable', 'required_with:periode_akhir', 'date'],
            'periode_akhir' => ['nullable', 'required_with:periode_awal', 'date', 'after_or_equal:periode_awal'],
        ];
    }
}
