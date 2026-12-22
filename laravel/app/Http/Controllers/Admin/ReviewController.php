<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerasiReviewRequest;
use App\Http\Requests\ReviewModerationFilterRequest;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index(ReviewModerationFilterRequest $request)
    {
        $this->authorize('viewAny', Review::class);
        $status = $request->validated('status');

        $reviews = Review::with(['pembeli.user', 'produk'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('tanggal_review')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'status'));
    }

    public function sembunyikan(ModerasiReviewRequest $request, Review $review)
    {
        $this->authorize('moderate', $review);
        $request->validated();

        $review->update([
            'status' => 'disembunyikan',
            'alasan_moderasi' => $request->validated('alasan'),
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil disembunyikan.');
    }

    public function tampilkan(Review $review)
    {
        $this->authorize('moderate', $review);

        $review->update([
            'status' => 'tampil',
            'alasan_moderasi' => null,
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil ditampilkan.');
    }

    public function destroy(ModerasiReviewRequest $request, Review $review)
    {
        $this->authorize('forceDelete', $review);
        $request->validated();
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
