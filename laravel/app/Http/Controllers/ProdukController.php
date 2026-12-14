<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function show(int $id)
    {
        $produk = Produk::with('penjual')
            ->whereIn('status', [Produk::STATUS_DISETUJUI, 'active'])
            ->findOrFail($id);

        $gambarUrl = $this->gambarUrl($produk->gambar);

        return view('produk.show', compact('produk', 'gambarUrl'));
    }

    private function gambarUrl(?string $gambar): ?string
    {
        if (!$gambar) {
            return null;
        }

        if (Str::startsWith($gambar, ['http://', 'https://', '/'])) {
            return $gambar;
        }

        if (Str::startsWith($gambar, 'images/')) {
            return is_file(public_path($gambar)) ? asset($gambar) : null;
        }

        return Storage::disk('public')->exists($gambar)
            ? Storage::disk('public')->url($gambar)
            : null;
    }
}
