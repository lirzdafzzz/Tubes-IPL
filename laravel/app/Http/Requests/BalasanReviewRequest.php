<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BalasanReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $review = $this->route('review');

        return [
            'balasan' => ['required', 'string', 'max:500'],
            'review_id' => [
                'required',
                'integer',
                Rule::in([(int) $review->id]),
            ],
        ];
    }
}
