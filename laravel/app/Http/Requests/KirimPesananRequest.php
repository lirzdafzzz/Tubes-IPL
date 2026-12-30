<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KirimPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'penjual';
    }

    public function rules(): array
    {
        return [
            'no_resi' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_resi.required' => 'Nomor resi wajib diisi sebelum pesanan dikirim.',
            'no_resi.max' => 'Nomor resi maksimal 50 karakter.',
        ];
    }
}
