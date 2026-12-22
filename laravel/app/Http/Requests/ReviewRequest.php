<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
            'produk_id' => [
                'nullable',
                'integer',
                Rule::in([(int) $this->route('id')]),
            ],
            'kembali_ke' => ['nullable', Rule::in(['ulasan-saya'])],
        ];
    }
}
