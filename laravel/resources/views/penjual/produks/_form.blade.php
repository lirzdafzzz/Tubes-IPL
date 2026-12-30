<div class="row g-3">
    <div class="col-md-8">
        <label for="nama_produk" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
        <input
            type="text"
            id="nama_produk"
            name="nama_produk"
            value="{{ old('nama_produk', $produk->nama_produk) }}"
            class="form-control @error('nama_produk') is-invalid @enderror"
            placeholder="Contoh: Linen Breeze Midi Dress"
            required>
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoriList as $kat)
                <option value="{{ $kat }}" @selected(old('kategori', $produk->kategori) === $kat)>
                    {{ $kat }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ukuran" class="form-label fw-semibold small">Ukuran <span class="text-danger">*</span></label>
        <input
            type="text"
            id="ukuran"
            name="ukuran"
            value="{{ old('ukuran', $produk->ukuran) }}"
            class="form-control @error('ukuran') is-invalid @enderror"
            placeholder="Contoh: S, M, L, XL atau 39, 40, 41"
            required>
        <div class="form-text">Pisahkan dengan koma jika tersedia lebih dari satu ukuran.</div>
        @error('ukuran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="warna" class="form-label fw-semibold small">Warna <span class="text-danger">*</span></label>
        <input
            type="text"
            id="warna"
            name="warna"
            value="{{ old('warna', $produk->warna) }}"
            class="form-control @error('warna') is-invalid @enderror"
            placeholder="Contoh: Hitam, Cream, Olive"
            required>
        <div class="form-text">Pisahkan dengan koma jika tersedia beberapa warna.</div>
        @error('warna')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="harga" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
        <input
            type="number"
            id="harga"
            name="harga"
            min="1000"
            step="500"
            value="{{ old('harga', $produk->harga ? (int) $produk->harga : '') }}"
            class="form-control @error('harga') is-invalid @enderror"
            placeholder="250000"
            required>
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="stok" class="form-label fw-semibold small">Jumlah Stok <span class="text-danger">*</span></label>
        <input
            type="number"
            id="stok"
            name="stok"
            min="0"
            value="{{ old('stok', $produk->stok ?? 0) }}"
            class="form-control @error('stok') is-invalid @enderror"
            required>
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold small">Status Moderasi / Tayang</label>
        @if ($produk->exists && in_array($produk->status, [\App\Models\Produk::STATUS_DISETUJUI, \App\Models\Produk::STATUS_NONAKTIF], true))
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="disetujui" @selected(old('status', $produk->status) === 'disetujui')>Disetujui (Tampil di Katalog)</option>
                <option value="nonaktif" @selected(old('status', $produk->status) === 'nonaktif')>Nonaktif (Disembunyikan)</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        @else
            <div class="form-control bg-light">
                <span class="badge {{ $produk->status_badge_class }}">{{ $produk->status_label }}</span>
            </div>
            <div class="form-text">
                @if ($produk->exists && $produk->status === \App\Models\Produk::STATUS_DITOLAK)
                    Menyimpan revisi akan mengajukan ulang produk ke antrean moderasi Admin.
                @else
                    Produk baru berstatus <strong>Menunggu</strong> hingga disetujui Admin.
                @endif
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold small">Deskripsi Produk <span class="text-danger">*</span></label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Jelaskan bahan, detail jahitan, panduan ukuran, dan keunggulan produk..."
            required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="gambar" class="form-label fw-semibold small">Gambar Produk (JPG, PNG, WEBP, maks 2 MB)</label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept="image/jpeg,image/png,image/webp"
            class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($produk->exists && !empty($produk->gambar))
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                <label class="form-check-label small text-danger" for="hapus_gambar">
                    Hapus gambar saat ini (gunakan placeholder default)
                </label>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold small d-block">Preview Gambar</label>
        <img
            id="gambar-preview"
            src="{{ $produk->exists ? $produk->gambar_url : asset('images/demo/placeholder-product.svg') }}"
            alt="Preview produk"
            class="rounded border"
            style="width: 110px; height: 135px; object-fit: cover;">
    </div>
</div>

@push('scripts')
<script>
    const inputGambar = document.getElementById('gambar');
    const previewGambar = document.getElementById('gambar-preview');
    if (inputGambar && previewGambar) {
        inputGambar.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                previewGambar.src = URL.createObjectURL(file);
            }
        });
    }
</script>
@endpush
