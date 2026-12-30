<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bintang' => ['nullable', 'integer', Rule::in([1, 2, 3, 4, 5])],
            'urutan' => ['nullable', Rule::in(['terbaru', 'terlama'])],
        ];
    }
}
