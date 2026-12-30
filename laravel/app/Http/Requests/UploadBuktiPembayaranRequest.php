<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadBuktiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pembeli';
    }

    public function rules(): array
    {
        return [
            'metode_pembayaran' => [
                'required',
                'string',
                'in:transfer_bca,transfer_mandiri,ewallet_dana,ewallet_ovo',
            ],
            'bukti_bayar' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
            'bukti_bayar.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_bayar.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ];
    }
}
