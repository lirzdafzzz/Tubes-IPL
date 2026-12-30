<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - CHO&amp;CO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink:#202532; --muted:#667085; --line:#dde2e8; --teal:#2d5260; --orange:#e9a23b; }
        * { box-sizing:border-box; } body { margin:0; background:#f5f6f8; color:var(--ink); font-family:Arial, Helvetica, sans-serif; }
        .topbar { height:86px; background:white; border-bottom:1px solid #e8eaed; display:flex; align-items:center; }
        .topbar-inner { width:min(1320px, calc(100% - 48px)); margin:auto; display:flex; align-items:center; }
        .brand { color:#263846; font-size:23px; font-weight:800; text-decoration:none; margin-right:28px; }
        .brand span { color:#d4902e; }
        .search-wrap { flex:1; max-width:1080px; height:40px; display:flex; border:1px solid #d7dde3; border-radius:10px; overflow:hidden; }
        .search-wrap input { border:0; outline:0; flex:1; padding:0 16px; }
        .search-wrap button { width:52px; border:0; background:var(--orange); color:white; }
        .top-actions { display:flex; gap:18px; margin-left:auto; padding-left:16px; }
        .top-actions a { color:#4c5665; text-decoration:none; }
        .categories { height:48px; background:white; border-bottom:1px solid #dfe3e7; display:flex; align-items:center; justify-content:center; gap:26px; }
        .categories a { color:#4d5562; text-decoration:none; font-size:12px; text-transform:uppercase; }
        .container-main { width:min(1188px, calc(100% - 48px)); margin:34px auto 70px; }
        .breadcrumb { color:#5f76a7; font-size:13px; margin-bottom:16px; }
        .breadcrumb a { color:#5f76a7; text-decoration:none; }
        h1 { font-size:26px; margin:0 0 22px; }
        .layout { display:grid; grid-template-columns:minmax(0, 1fr) 390px; gap:20px; align-items:start; }
        .card { background:white; border:1px solid #dfe3e8; border-radius:10px; box-shadow:0 2px 8px rgba(31,41,55,.04); }
        .store-head { height:48px; border-bottom:1px solid #dde2e8; display:flex; align-items:center; gap:9px; padding:0 16px; font-weight:700; }
        .store-icon { width:18px; height:18px; border:1.5px solid var(--teal); border-radius:4px; display:grid; place-items:center; color:var(--teal); }
        .cart-item { min-height:86px; display:grid; grid-template-columns:74px minmax(0,1fr) auto; gap:14px; align-items:center; margin:0 16px; }
        .product-image { width:66px; height:66px; border-radius:8px; background:#d9ecf0; display:grid; place-items:center; overflow:hidden; }
        .product-image img { width:100%; height:100%; object-fit:cover; }
        .product-name { font-weight:700; font-size:14px; }
        .product-meta { color:#697386; font-size:12px; margin-top:5px; }
        .item-price { text-align:right; font-size:13px; }
        .item-price strong { display:block; margin-top:8px; }
        .section-title { font-size:16px; font-weight:700; margin:22px 0 10px; }
        .address-card { padding:12px 16px; }
        .address-card strong { font-size:13px; }
        .address-card p { margin:5px 0 0; color:#667085; font-size:12px; line-height:1.5; }
        .change-address { border:0; background:#f4f6f8; color:#4f6070; border-radius:6px; padding:7px 12px; font-size:12px; float:right; }
        .address-form { padding:0 16px 16px; }
        .address-form textarea { width:100%; border:1px solid #dfe3e8; border-radius:8px; padding:12px; outline:none; font-size:13px; resize:vertical; }
        .address-form textarea:focus { border-color:#638a94; box-shadow:0 0 0 3px rgba(45,82,96,.08); }
        .payment-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; }
        .payment { position:relative; min-height:60px; border:1px solid #e1e5e9; border-radius:8px; display:flex; align-items:center; gap:10px; padding:10px 12px; cursor:pointer; background:white; }
        .payment.active { border:1.5px solid var(--teal); box-shadow:0 0 0 1px var(--teal); }
        .payment input { position:absolute; opacity:0; }
        .payment-icon { width:22px; height:22px; color:#4c5968; }
        .payment-name { font-size:13px; font-weight:700; }
        .payment-sub { color:#697386; font-size:11px; }
        .payment-check { margin-left:auto; color:var(--teal); font-weight:800; }
        .summary { padding:20px; position:sticky; top:20px; }
        .summary h2 { font-size:17px; margin:0 0 18px; }
        .summary-row { display:flex; justify-content:space-between; font-size:13px; margin:10px 0; }
        .summary-total { border-top:1px solid #edf0f3; margin-top:14px; padding-top:14px; display:flex; justify-content:space-between; }
        .summary-total strong { font-size:19px; }
        .checkout-btn { width:100%; height:45px; border:0; border-radius:8px; background:var(--teal); color:white; font-weight:700; margin-top:16px; }
        .secure { text-align:center; color:#7b8491; font-size:11px; margin-top:10px; }
        @media (max-width:950px) { .layout { grid-template-columns:1fr; } .summary { position:static; } }
        @media (max-width:620px) {
            .topbar-inner { width:calc(100% - 28px); }.search-wrap { display:none; }.categories { overflow-x:auto; justify-content:flex-start; padding:0 14px; }
            .container-main { width:calc(100% - 28px); }.payment-grid { grid-template-columns:1fr; }.cart-item { grid-template-columns:62px minmax(0,1fr); }.item-price { grid-column:2; text-align:left; }
        }
    </style>
</head>
<body>
<header class="topbar"><div class="topbar-inner">
    <a class="brand" href="{{ url('/') }}">CHO&amp;<span>CO</span></a>
    <div class="search-wrap"><input type="search" placeholder="Cari produk favoritmu"><button type="button">⌕</button></div>
    <div class="top-actions"><a href="#">♙ Log in</a><a href="#">♡</a><a href="#">♧</a><a href="{{ route('cart.index') }}">▢</a></div>
</div></header>
<nav class="categories"><a href="#">Wanita</a><a href="#">Pria</a><a href="#">Sports</a><a href="#">Anak</a><a href="#">Luxury</a><a href="#">Beauty</a></nav>

<main class="container-main">
    <div class="breadcrumb"><a href="{{ url('/') }}">Beranda</a> &nbsp;›&nbsp; <a href="{{ route('cart.index') }}">Keranjang Belanja</a> &nbsp;›&nbsp; <strong>Checkout</strong></div>
    <h1>Checkout Pesanan ({{ $keranjang->itemKeranjangs->count() }} Produk)</h1>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <form action="{{ route('checkout.proses') }}" method="POST" id="checkout-form">
        @csrf
        <div class="layout">
            <div>
                <section class="card">
                    <div class="store-head"><span class="store-icon">▦</span> Urban Muse Boutique</div>
                    @foreach($keranjang->itemKeranjangs as $item)
                        <article class="cart-item">
                            <div class="product-image">
                                @if($item->produk->gambar)<img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->produk->nama_produk }}">
                                @else
                                    <svg width="58" height="58" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="28" fill="#eef9fb"/><path d="M18 45c5-2 8-7 10-12l7-12 9 5 3 13c6 3 9 6 9 10H14c0-2 1-3 4-4z" fill="#4e9aa6"/><path d="M24 32l10 4M22 37l12 5M21 42l10 4" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>
                                @endif
                            </div>
                            <div><div class="product-name">{{ $item->produk->nama_produk }}</div><div class="product-meta">Ukuran: {{ $item->produk->ukuran }} • Warna: {{ $item->produk->warna ?: '-' }} • Stok: {{ $item->produk->stok }}</div></div>
                            <div class="item-price">Rp {{ number_format($item->produk->harga, 0, ',', '.') }} × {{ $item->jumlah }}<strong>Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>
                        </article>
                    @endforeach
                </section>

                <h2 class="section-title">Alamat Pengiriman</h2>
                <section class="card address-card">
                    <button type="button" class="change-address" onclick="document.getElementById('address-edit').style.display='block'">Ubah Alamat</button>
                    <strong>Alamat Pengiriman (Utama)</strong>
                    <p>{{ Auth::user()->name }} &nbsp; {{ Auth::user()->phone ?? '' }}</p>
                    <p id="address-preview">{{ old('alamat_pengiriman', $alamat) ?: 'Belum ada alamat pengiriman' }}</p>
                </section>
                <section class="address-form" id="address-edit" style="{{ old('alamat_pengiriman') || !$alamat ? 'display:block' : 'display:none' }}">
                    <textarea name="alamat_pengiriman" rows="3" oninput="document.getElementById('address-preview').textContent=this.value" required>{{ old('alamat_pengiriman', $alamat) }}</textarea>
                </section>

                <h2 class="section-title">Metode Pembayaran (Simulasi)</h2>
                <div class="payment-grid">
                    <label class="payment active"><input type="radio" name="metode" value="transfer_bca" checked><span class="payment-icon">▰</span><span><span class="payment-name">Virtual Account</span><div class="payment-sub">Simulasi Bank Mandiri/BCA</div></span><span class="payment-check">✓</span></label>
                    <label class="payment"><input type="radio" name="metode" value="ewallet_dana"><span class="payment-icon">▦</span><span><span class="payment-name">QRIS / E-Wallet</span><div class="payment-sub">Simulasi</div></span></label>
                    <label class="payment"><input type="radio" name="metode" value="cod"><span class="payment-icon">▣</span><span><span class="payment-name">COD</span><div class="payment-sub">Simulasi Bayar di Tempat</div></span></label>
                </div>
            </div>

            <aside class="card summary">
                <h2>Ringkasan Belanja</h2>
                <div class="summary-row"><span>Total Harga ({{ $keranjang->itemKeranjangs->count() }} Produk)</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <div class="summary-row"><span>Pengiriman (Simulasi)</span><strong>Rp 20.000</strong></div>
                <div class="summary-row"><span>Diskon</span><strong>-Rp 0</strong></div>
                <div class="summary-total"><strong>Total Pembayaran:</strong><strong>Rp {{ number_format($total + 20000, 0, ',', '.') }}</strong></div>
                <button class="checkout-btn" type="submit">PROSES CHECKOUT ({{ $keranjang->itemKeranjangs->count() }} Produk)</button>
                <div class="secure">Transaksi aman dengan simulasi sistem CHO&amp;CO. Stok langsung diperbarui setelah pembayaran berhasil.</div>
            </aside>
        </div>
    </form>
</main>
<script>
document.querySelectorAll('.payment').forEach(function(payment) {
    payment.addEventListener('click', function() {
        document.querySelectorAll('.payment').forEach(function(item) {
            item.classList.remove('active');
            var check = item.querySelector('.payment-check');
            if (check) check.remove();
        });
        payment.classList.add('active');
        payment.insertAdjacentHTML('beforeend', '<span class="payment-check">✓</span>');
    });
});
</script>
</body>
</html>
