<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectPaymentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $reason = $this->input('alasan_tolak');

        if (is_string($reason)) {
            $this->merge(['alasan_tolak' => trim($reason)]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'alasan_tolak' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi.',
            'alasan_tolak.max' => 'Alasan penolakan maksimal 255 karakter.',
        ];
    }
}
