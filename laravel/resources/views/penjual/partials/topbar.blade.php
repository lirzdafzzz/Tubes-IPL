<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border: 1px solid #e7d9ca !important;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge text-bg-primary">Area Penjual</span>
                @if (!empty($isDemoMode))
                    <span class="badge text-bg-warning text-dark" title="Fallback aktif karena modul login belum digabungkan">
                        Mode Fallback Demo
                    </span>
                @endif
            </div>
            <h1 class="h4 fw-bold mb-0">{{ $penjual->nama_toko }}</h1>
            <p class="text-muted small mb-0">{{ $penjual->deskripsi_toko ?? 'Kelola katalog dan stok produk toko Anda.' }}</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if (!empty($isDemoMode) && isset($demoSellers) && $demoSellers->count() > 1)
                <form action="{{ route('penjual.switch-demo') }}" method="POST" class="d-flex align-items-center gap-1">
                    @csrf
                    <select name="penjual_id" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Pilih Toko Demo">
                        @foreach ($demoSellers as $sellerOption)
                            <option value="{{ $sellerOption->id }}" @selected($sellerOption->id === $penjual->id)>
                                Toko: {{ $sellerOption->nama_toko }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            <a href="{{ route('penjual.dashboard') }}"
               class="btn btn-sm {{ request()->routeIs('penjual.dashboard') ? 'btn-cho' : 'btn-outline-secondary' }}">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
            <a href="{{ route('penjual.produks.index') }}"
               class="btn btn-sm {{ request()->routeIs('penjual.produks.index') ? 'btn-cho' : 'btn-outline-secondary' }}">
                <i class="bi bi-box-seam me-1"></i> Kelola Produk
            </a>
            <a href="{{ route('penjual.produks.create') }}"
               class="btn btn-sm {{ request()->routeIs('penjual.produks.create') ? 'btn-cho' : 'btn-success' }}">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar dari akun
                </button>
            </form>
        </div>
    </div>
</div>
