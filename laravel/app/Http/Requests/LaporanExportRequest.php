<?php

namespace App\Http\Requests;

class LaporanExportRequest extends LaporanFilterRequest
{
    public function rules(): array
    {
        return [
            'periode_awal' => ['required', 'date'],
            'periode_akhir' => ['required', 'date', 'after_or_equal:periode_awal'],
        ];
    }
}
