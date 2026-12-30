<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $notifikasis = $user->notifikasis()
            ->orderByDesc('tanggal_kirim')
            ->orderByDesc('id')
            ->paginate(15);

        $unreadCount = $user->notifikasis()
            ->where('status_baca', false)
            ->count();

        return view('notifikasi.index', compact('notifikasis', 'unreadCount'));
    }

    public function markRead(Request $request, int $notifikasi): RedirectResponse
    {
        $request->user()->notifikasis()
            ->whereKey($notifikasi)
            ->firstOrFail()
            ->update(['status_baca' => true]);

        return redirect()
            ->route('notifikasis.index')
            ->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->notifikasis()
            ->where('status_baca', false)
            ->update(['status_baca' => true]);

        return redirect()
            ->route('notifikasis.index')
            ->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
