<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Penjual;
use App\Models\Produk;
use App\Support\SellerContext;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenjualProdukController extends Controller
{
    /**
     * List products owned by the active seller with search, filter, and quick stock controls.
     */
    public function index(Request $request): View
    {
        $penjual = SellerContext::current();
        $filters = $request->only(['search', 'kategori', 'status', 'stok_filter']);

        $query = Produk::ownedBy($penjual->id)->withCount('reviews');

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('warna', 'like', "%{$search}%")
                    ->orWhere('ukuran', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        match ($filters['stok_filter'] ?? '') {
            'habis' => $query->where('stok', '<=', 0),
            'menipis' => $query->whereBetween('stok', [1, 5]),
            'tersedia' => $query->where('stok', '>', 5),
            default => null,
        };

        $produks = $query->orderByDesc('id_produk')->paginate(10)->withQueryString();

        return view('penjual.produks.index', [
            'penjual' => $penjual,
            'isDemoMode' => SellerContext::isDemoMode(),
            'demoSellers' => SellerContext::isDemoMode() ? Penjual::orderBy('id')->get() : collect(),
            'produks' => $produks,
            'filters' => $filters,
            'kategoriList' => Produk::KATEGORI_LIST,
        ]);
    }

    /**
     * Show form to create a new product.
     */
    public function create(): View
    {
        $penjual = SellerContext::current();

        return view('penjual.produks.create', [
            'penjual' => $penjual,
            'produk' => new Produk(['status' => Produk::STATUS_MENUNGGU, 'stok' => 10]),
            'kategoriList' => Produk::KATEGORI_LIST,
            'ukuranList' => Produk::UKURAN_LIST,
        ]);
    }

    /**
     * Store a newly created product owned by the active seller with initial status "menunggu".
     */
    public function store(Request $request): RedirectResponse
    {
        $penjual = SellerContext::current();
        $validated = $this->validateProduk($request);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produks', 'public');
        }

        Produk::create([
            'id_penjual' => $penjual->id,
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'ukuran' => $validated['ukuran'],
            'warna' => $validated['warna'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambarPath,
            'status' => Produk::STATUS_MENUNGGU,
            'alasan_penolakan' => null,
        ]);

        return redirect()
            ->route('penjual.produks.index')
            ->with('success', 'Produk baru berhasil ditambahkan dengan status Menunggu Moderasi Admin.');
    }

    /**
     * Show form to edit an owned product.
     */
    public function edit(Produk $produk): View
    {
        $penjual = $this->authorizeOwnership($produk);

        return view('penjual.produks.edit', [
            'penjual' => $penjual,
            'produk' => $produk,
            'kategoriList' => Produk::KATEGORI_LIST,
            'ukuranList' => Produk::UKURAN_LIST,
        ]);
    }

    /**
     * Update an owned product. Rejected products automatically resubmit to "menunggu".
     */
    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $this->authorizeOwnership($produk);
        $validated = $this->validateProduk($request);

        $gambarPath = $produk->gambar;

        if ($request->boolean('hapus_gambar')) {
            $this->deleteStoredImageIfOwned($produk->gambar);
            $gambarPath = null;
        }

        if ($request->hasFile('gambar')) {
            $this->deleteStoredImageIfOwned($produk->gambar);
            $gambarPath = $request->file('gambar')->store('produks', 'public');
        }

        $wasRejected = $produk->status === Produk::STATUS_DITOLAK;
        $nextStatus = $produk->status;
        $nextReason = $produk->alasan_penolakan;

        if ($wasRejected) {
            $nextStatus = Produk::STATUS_MENUNGGU;
            $nextReason = null;
        } elseif (
            in_array($produk->status, [Produk::STATUS_DISETUJUI, Produk::STATUS_NONAKTIF], true)
            && isset($validated['status'])
            && in_array($validated['status'], [Produk::STATUS_DISETUJUI, Produk::STATUS_NONAKTIF], true)
        ) {
            $nextStatus = $validated['status'];
        }

        $produk->update([
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'ukuran' => $validated['ukuran'],
            'warna' => $validated['warna'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambarPath,
            'status' => $nextStatus,
            'alasan_penolakan' => $nextReason,
        ]);

        $message = $wasRejected
            ? "Produk \"{$produk->nama_produk}\" berhasil direvisi dan diajukan ulang untuk moderasi Admin."
            : "Produk \"{$produk->nama_produk}\" berhasil diperbarui.";

        return redirect()
            ->route('penjual.produks.index')
            ->with('success', $message);
    }

    /**
     * Update stock (and active/inactive toggle only if already approved) from the list/dashboard.
     */
    public function updateStok(Request $request, Produk $produk): RedirectResponse
    {
        $this->authorizeOwnership($produk);

        $validated = $request->validate([
            'stok' => ['required', 'integer', 'min:0', 'max:999999'],
            'status' => ['nullable', Rule::in([Produk::STATUS_DISETUJUI, Produk::STATUS_NONAKTIF])],
        ]);

        $updateData = ['stok' => (int) $validated['stok']];

        if (
            in_array($produk->status, [Produk::STATUS_DISETUJUI, Produk::STATUS_NONAKTIF], true)
            && ! empty($validated['status'])
        ) {
            $updateData['status'] = $validated['status'];
        }

        $produk->update($updateData);

        return redirect()
            ->back()
            ->with('success', "Stok \"{$produk->nama_produk}\" diperbarui (Stok: {$produk->stok}, Status: {$produk->status_label}).");
    }

    /**
     * Delete an owned product.
     */
    public function destroy(Produk $produk): RedirectResponse
    {
        $this->authorizeOwnership($produk);

        $namaProduk = $produk->nama_produk;

        try {
            $produk->delete();
            $this->deleteStoredImageIfOwned($produk->gambar);
        } catch (QueryException $e) {
            return redirect()
                ->route('penjual.produks.index')
                ->with('error', "Produk \"{$namaProduk}\" tidak dapat dihapus karena masih terkait dengan data ulasan atau pesanan. Anda dapat mengubah statusnya menjadi Nonaktif.");
        }

        return redirect()
            ->route('penjual.produks.index')
            ->with('success', "Produk \"{$namaProduk}\" berhasil dihapus.");
    }

    /**
     * Resubmit a rejected product back to the Admin moderation queue.
     */
    public function resubmit(Produk $produk): RedirectResponse
    {
        $this->authorizeOwnership($produk);

        if ($produk->status !== Produk::STATUS_DITOLAK) {
            return redirect()
                ->back()
                ->with('error', 'Hanya produk berstatus Ditolak yang dapat diajukan ulang.');
        }

        $produk->update([
            'status' => Produk::STATUS_MENUNGGU,
            'alasan_penolakan' => null,
        ]);

        return redirect()
            ->route('penjual.produks.index')
            ->with('success', "Produk \"{$produk->nama_produk}\" berhasil diajukan ulang untuk moderasi Admin.");
    }

    /**
     * Mark a seller moderation notification as read.
     */
    public function markNotifikasiRead(Notifikasi $notifikasi): RedirectResponse
    {
        $penjual = SellerContext::current();

        abort_if((int) $notifikasi->id_user !== (int) $penjual->id_user, 403);

        $notifikasi->update(['status_baca' => true]);

        return redirect()->back();
    }

    private function authorizeOwnership(Produk $produk): Penjual
    {
        $penjual = SellerContext::current();

        abort_if(
            (int) $produk->id_penjual !== (int) $penjual->id,
            403,
            'Akses ditolak: Anda hanya dapat mengelola produk milik toko Anda sendiri.'
        );

        return $penjual;
    }

    private function validateProduk(Request $request): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Produk::KATEGORI_LIST)],
            'ukuran' => ['required', 'string', 'max:100'],
            'warna' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:1000', 'max:99999999'],
            'stok' => ['required', 'integer', 'min:0', 'max:999999'],
            'status' => ['nullable', Rule::in([Produk::STATUS_DISETUJUI, Produk::STATUS_NONAKTIF])],
            'deskripsi' => ['required', 'string', 'min:10', 'max:3000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
            'ukuran.required' => 'Ukuran produk wajib diisi.',
            'warna.required' => 'Warna produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
            'gambar.image' => 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function deleteStoredImageIfOwned(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
