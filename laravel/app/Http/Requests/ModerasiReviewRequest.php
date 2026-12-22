<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerasiReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $review = $this->route('review');
        $reviewId = $review instanceof Review ? $review->id : $review;
        $aksi = $this->routeIs('admin.reviews.sembunyikan') ? 'sembunyikan' : 'hapus';

        return [
            'alasan' => ['required', 'string', 'max:1000'],
            'review_id' => ['required', 'integer', Rule::in([(int) $reviewId])],
            'aksi' => ['required', Rule::in([$aksi])],
        ];
    }
}
