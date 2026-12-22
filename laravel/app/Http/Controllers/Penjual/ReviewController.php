<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Http\Requests\BalasanReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewSellerReviews', Review::class);

        $reviews = Review::with(['produk', 'pembeli.user'])
            ->whereHas('produk.penjual', function ($query) use ($request) {
                $query->where('id_user', $request->user()->id);
            })
            ->orderByDesc('tanggal_review')
            ->paginate(10)
            ->withQueryString();

        return view('penjual.reviews.index', compact('reviews'));
    }

    public function balas(BalasanReviewRequest $request, Review $review)
    {
        $this->authorize('reply', $review);

        $review->update([
            'balasan' => $request->validated('balasan'),
            'balasan_at' => now(),
        ]);

        return redirect()->route('penjual.reviews.index')
            ->with('success', 'Balasan ulasan berhasil disimpan.');
    }
}
