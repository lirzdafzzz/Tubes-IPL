<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - CHO&amp;CO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink:#202532; --muted:#667085; --line:#dde2e8; --teal:#2d5260; --orange:#e9a23b; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f5f6f8; color:var(--ink); font-family:Arial, Helvetica, sans-serif; }
        .topbar { height:86px; background:white; display:flex; align-items:center; border-bottom:1px solid #e8eaed; }
        .topbar-inner { width:min(1320px, calc(100% - 48px)); margin:auto; display:flex; align-items:center; }
        .brand { color:#263846; font-size:23px; line-height:1; letter-spacing:.5px; font-weight:800; text-decoration:none; margin-right:28px; }
        .brand span { color:#d4902e; }
        .search-wrap { flex:1; max-width:1080px; height:40px; display:flex; border:1px solid #d7dde3; border-radius:10px; overflow:hidden; }
        .search-wrap input { border:0; outline:0; flex:1; padding:0 16px; color:#5e6672; }
        .search-wrap button { width:52px; border:0; background:var(--orange); color:white; }
        .top-actions { display:flex; align-items:center; gap:18px; margin-left:auto; padding-left:16px; }
        .top-actions a { color:#4c5665; text-decoration:none; font-size:14px; }
        .cart-badge { position:relative; }
        .cart-badge::after { content:"{{ $keranjang->itemKeranjangs->count() }}"; position:absolute; top:-12px; right:-9px; width:18px; height:18px; border-radius:50%; background:#e9a23b; color:white; display:grid; place-items:center; font-size:10px; }
        .categories { height:48px; background:white; border-bottom:1px solid #dfe3e7; display:flex; align-items:center; justify-content:center; gap:26px; }
        .categories a { color:#4d5562; text-decoration:none; font-size:12px; text-transform:uppercase; }
        .container-main { width:min(1188px, calc(100% - 48px)); margin:34px auto 70px; }
        .breadcrumb { color:#5f76a7; font-size:13px; margin-bottom:16px; }
        .breadcrumb a { color:#5f76a7; text-decoration:none; }
        h1 { font-size:26px; margin:0 0 22px; font-weight:750; }
        .layout { display:grid; grid-template-columns:minmax(0, 1fr) 320px; gap:22px; align-items:start; }
        .card { background:white; border:1px solid #dfe3e8; border-radius:10px; box-shadow:0 2px 8px rgba(31,41,55,.04); }
        .store-head { height:50px; border-bottom:1px solid #dde2e8; display:flex; align-items:center; gap:10px; padding:0 16px; font-weight:700; font-size:14px; }
        .store-icon { width:18px; height:18px; border:1.5px solid var(--teal); border-radius:4px; display:grid; place-items:center; color:var(--teal); font-size:10px; }
        .cart-item { min-height:126px; display:grid; grid-template-columns:34px 74px minmax(260px, 1fr) 120px; gap:12px; align-items:center; margin:0 16px; border-bottom:1px solid #edf0f3; }
        .cart-item:last-child { border-bottom:0; }
        .check { appearance:none; width:18px; height:18px; border:1.5px solid #9da7b3; border-radius:3px; display:grid; place-items:center; }
        .check:checked { background:var(--teal); border-color:var(--teal); }
        .check:checked::after { content:"✓"; color:white; font-size:12px; }
        .product-image { width:74px; height:74px; border-radius:8px; background:#d9ecf0; display:grid; place-items:center; overflow:hidden; }
        .product-image img { width:100%; height:100%; object-fit:cover; }
        .product-name { font-size:15px; font-weight:700; margin-bottom:5px; }
        .product-meta { color:#697386; font-size:12px; }
        .price { color:#202532; font-size:14px; font-weight:700; margin-top:8px; }
        .item-side { text-align:right; }
        .qty { display:inline-flex; height:38px; border:1px solid #dfe3e8; border-radius:8px; overflow:hidden; margin-bottom:12px; }
        .qty form { margin:0; }
        .qty button { width:38px; height:36px; border:0; background:white; color:#667085; font-size:18px; }
        .qty button:disabled { color:#c0c5cc; cursor:not-allowed; background:#fafafa; }
        .qty input { width:38px; height:36px; border:0; text-align:center; background:white; color:#202532; font-weight:700; }
        .subtotal { display:block; font-size:14px; font-weight:700; }
        .delete-form { display:inline; }
        .delete-btn { border:0; background:transparent; color:#7d8796; padding:8px 0 0 10px; }
        .summary { padding:20px; position:sticky; top:20px; }
        .summary h2 { font-size:17px; margin:0 0 18px; }
        .summary-row { display:flex; justify-content:space-between; font-size:13px; margin:10px 0; }
        .summary-row strong { font-weight:700; }
        .summary-total { border-top:1px solid #edf0f3; margin-top:16px; padding-top:14px; display:flex; justify-content:space-between; align-items:center; }
        .summary-total strong { font-size:20px; }
        .checkout-btn { width:100%; height:45px; border:0; border-radius:8px; background:#d58a31; color:white; font-weight:700; margin-top:16px; text-decoration:none; display:grid; place-items:center; }
        .empty { padding:70px 20px; text-align:center; }
        .empty a { color:white; background:var(--teal); border-radius:8px; padding:11px 18px; text-decoration:none; display:inline-block; margin-top:12px; }
        .alert { border-radius:8px; }
        @media (max-width:900px) {
            .topbar-inner { width:calc(100% - 28px); }
            .search-wrap { display:none; }
            .layout { grid-template-columns:1fr; }
            .container-main { width:calc(100% - 28px); }
            .summary { position:static; }
        }
        @media (max-width:620px) {
            .topbar { height:70px; }
            .categories { overflow-x:auto; justify-content:flex-start; padding:0 14px; }
            .cart-item { grid-template-columns:26px 62px minmax(0,1fr); padding:14px 0; }
            .product-image { width:62px; height:62px; }
            .item-side { grid-column:3; text-align:left; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ url('/') }}">CHO&amp;<span>CO</span></a>
        <div class="search-wrap">
            <input type="search" placeholder="Cari produk favoritmu">
            <button type="button" aria-label="Cari">⌕</button>
        </div>
        <div class="top-actions">
            <a href="#">Log in</a>
            <a href="#" aria-label="Favorit">♡</a>
            <a href="#" aria-label="Notifikasi">♧</a>
            <a class="cart-badge" href="{{ route('cart.index') }}" aria-label="Keranjang">▢</a>
        </div>
    </div>
</header>
<nav class="categories" aria-label="Kategori">
    <a href="#">Wanita</a><a href="#">Pria</a><a href="#">Sports</a><a href="#">Anak</a><a href="#">Luxury</a><a href="#">Beauty</a>
</nav>

<main class="container-main">
    <div class="breadcrumb"><a href="{{ url('/') }}">Beranda</a> &nbsp;›&nbsp; <strong>Keranjang Belanja</strong></div>
    <h1>Keranjang Belanja ({{ $keranjang->itemKeranjangs->count() }} Produk)</h1>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    @if($keranjang->itemKeranjangs->isEmpty())
        <div class="card empty">
            <h4>Keranjang masih kosong</h4>
            <p class="text-muted">Yuk, pilih produk yang ingin kamu beli!</p>
            <a href="{{ url('/') }}">Lihat Produk</a>
        </div>
    @else
        <div class="layout">
            <section>
                <div class="card">
                    <div class="store-head"><span class="store-icon">▦</span> Urban Muse Boutique</div>
                    @foreach($keranjang->itemKeranjangs as $item)
                        <article class="cart-item">
                            <input class="check" type="checkbox" checked aria-label="Pilih {{ $item->produk->nama_produk }}">
                            <div class="product-image">
                                @if($item->produk->gambar)
                                    <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->produk->nama_produk }}">
                                @else
                                    <svg width="58" height="58" viewBox="0 0 64 64" aria-hidden="true">
                                        <circle cx="32" cy="32" r="28" fill="#eef9fb"/>
                                        <path d="M18 45c5-2 8-7 10-12l7-12 9 5 3 13c6 3 9 6 9 10H14c0-2 1-3 4-4z" fill="#4e9aa6"/>
                                        <path d="M24 32l10 4M22 37l12 5M21 42l10 4" stroke="white" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <div class="product-name">{{ $item->produk->nama_produk }}</div>
                                <div class="product-meta">{{ $item->produk->warna ? 'Warna: ' . $item->produk->warna . ' • ' : '' }}{{ $item->produk->ukuran ? 'Ukuran: ' . $item->produk->ukuran : '' }} • Stok: {{ $item->produk->stok }}</div>
                                <div class="price">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                            </div>
                            <div class="item-side">
                                <div class="qty">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="jumlah" value="{{ max(1, $item->jumlah - 1) }}">
                                        <button type="submit" aria-label="Kurangi" {{ $item->jumlah <= 1 ? 'disabled' : '' }}>−</button>
                                    </form>
                                    <input type="text" value="{{ $item->jumlah }}" readonly>
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="jumlah" value="{{ min($item->produk->stok, $item->jumlah + 1) }}">
                                        <button type="submit" aria-label="Tambah" {{ $item->jumlah >= $item->produk->stok ? 'disabled' : '' }}>+</button>
                                    </form>
                                </div>
                                <span class="subtotal">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                <form class="delete-form" action="{{ route('cart.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    @csrf @method('DELETE')
                                    <button class="delete-btn" type="submit" title="Hapus">🗑</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="card summary">
                <h2>Ringkasan Belanja</h2>
                <div class="summary-row"><span>Total Harga ({{ $keranjang->itemKeranjangs->count() }} Produk)</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <div class="summary-row"><span>Diskon</span><strong>-Rp 0</strong></div>
                <div class="summary-total"><strong>Total Pembayaran</strong><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <a class="checkout-btn" href="{{ route('checkout.index') }}">LANJUT KE CHECKOUT</a>
            </aside>
        </div>
    @endif
</main>
</body>
</html>
