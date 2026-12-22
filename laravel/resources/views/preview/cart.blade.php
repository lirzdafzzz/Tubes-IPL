<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - CHO&amp;CO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--ink:#202532;--line:#dde2e8;--teal:#2d5260;--orange:#e9a23b}*{box-sizing:border-box}body{margin:0;background:#f5f6f8;color:var(--ink);font-family:Arial,Helvetica,sans-serif}.topbar{height:86px;background:#fff;border-bottom:1px solid #e8eaed;display:flex;align-items:center}.topbar-inner{width:min(1320px,calc(100% - 48px));margin:auto;display:flex;align-items:center}.brand{color:#263846;font-size:23px;font-weight:800;text-decoration:none;margin-right:28px}.brand span{color:#d4902e}.search-wrap{flex:1;max-width:1080px;height:40px;display:flex;border:1px solid #d7dde3;border-radius:10px;overflow:hidden}.search-wrap input{border:0;outline:0;flex:1;padding:0 16px}.search-wrap button{width:52px;border:0;background:var(--orange);color:#fff}.top-actions{display:flex;gap:18px;margin-left:auto;padding-left:16px}.top-actions a{color:#4c5665;text-decoration:none}.categories{height:48px;background:#fff;border-bottom:1px solid #dfe3e7;display:flex;align-items:center;justify-content:center;gap:26px}.categories a{color:#4d5562;text-decoration:none;font-size:12px;text-transform:uppercase}.container-main{width:min(1188px,calc(100% - 48px));margin:34px auto 70px}.breadcrumb{color:#5f76a7;font-size:13px;margin-bottom:16px}.breadcrumb a{color:#5f76a7;text-decoration:none}h1{font-size:26px;margin:0 0 22px}.layout{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:22px}.card{background:#fff;border:1px solid #dfe3e8;border-radius:10px}.store-head{height:50px;border-bottom:1px solid #dde2e8;display:flex;align-items:center;gap:10px;padding:0 16px;font-weight:700}.store-icon{width:18px;height:18px;border:1.5px solid var(--teal);border-radius:4px;display:grid;place-items:center;color:var(--teal)}.cart-item{min-height:126px;display:grid;grid-template-columns:34px 74px minmax(260px,1fr) 120px;gap:12px;align-items:center;margin:0 16px}.check{appearance:none;width:18px;height:18px;border:1.5px solid #9da7b3;border-radius:3px}.check:checked{background:var(--teal);border-color:var(--teal)}.check:checked::after{content:"✓";color:#fff;display:block;text-align:center;font-size:12px}.product-image{width:74px;height:74px;border-radius:8px;background:#d9ecf0;display:grid;place-items:center}.product-name{font-size:15px;font-weight:700}.product-meta{color:#697386;font-size:12px;margin-top:5px}.price{font-size:14px;font-weight:700;margin-top:8px}.item-side{text-align:right}.qty{display:inline-flex;height:38px;border:1px solid #dfe3e8;border-radius:8px;overflow:hidden}.qty button{width:38px;border:0;background:#fff;font-size:18px}.qty input{width:38px;border:0;text-align:center}.subtotal{display:block;font-size:14px;font-weight:700;margin-top:8px}.summary{padding:20px}.summary h2{font-size:17px;margin:0 0 18px}.summary-row{display:flex;justify-content:space-between;font-size:13px;margin:10px 0}.summary-total{border-top:1px solid #edf0f3;margin-top:16px;padding-top:14px;display:flex;justify-content:space-between}.summary-total strong{font-size:20px}.checkout-btn{width:100%;height:45px;border:0;border-radius:8px;background:#d58a31;color:#fff;font-weight:700;margin-top:16px;display:grid;place-items:center;text-decoration:none}@media(max-width:900px){.layout{grid-template-columns:1fr}.container-main{width:calc(100% - 28px)}}@media(max-width:620px){.topbar-inner{width:calc(100% - 28px)}.search-wrap{display:none}.categories{overflow-x:auto;justify-content:flex-start;padding:0 14px}.cart-item{grid-template-columns:26px 62px minmax(0,1fr);padding:14px 0}.item-side{grid-column:3;text-align:left}.product-image{width:62px;height:62px}}
    </style>
</head>
<body>
<header class="topbar"><div class="topbar-inner"><a class="brand" href="{{ url('/') }}">CHO&amp;<span>CO</span></a><div class="search-wrap"><input type="search" placeholder="Cari produk favoritmu"><button>⌕</button></div><div class="top-actions"><a href="#">Log in</a><a href="#">♡</a><a href="#">♧</a><a href="{{ route('preview.cart') }}">▢</a></div></div></header>
<nav class="categories"><a href="#">Wanita</a><a href="#">Pria</a><a href="#">Sports</a><a href="#">Anak</a><a href="#">Luxury</a><a href="#">Beauty</a></nav>
<main class="container-main"><div class="breadcrumb"><a href="{{ url('/') }}">Beranda</a> › <strong>Keranjang Belanja</strong></div><h1>Keranjang Belanja ({{ $keranjang->itemKeranjangs->count() }} Produk)</h1>
<div class="layout"><section><div class="card"><div class="store-head"><span class="store-icon">▦</span> Urban Muse Boutique</div>@foreach($keranjang->itemKeranjangs as $item)<article class="cart-item" data-price="{{ (float) $item->produk->harga }}" data-stock="{{ (int) $item->produk->stok }}"><input class="check" type="checkbox" checked><div class="product-image"><svg width="58" height="58" viewBox="0 0 64 64"><circle cx="32" cy="32" r="28" fill="#eef9fb"/><path d="M18 45c5-2 8-7 10-12l7-12 9 5 3 13c6 3 9 6 9 10H14c0-2 1-3 4-4z" fill="#4e9aa6"/><path d="M24 32l10 4M22 37l12 5M21 42l10 4" stroke="white" stroke-width="3" stroke-linecap="round"/></svg></div><div><div class="product-name">{{ $item->produk->nama_produk }}</div><div class="product-meta">Ukuran: ALL • Warna: {{ isset($item->produk->warna) ? ($item->produk->warna ?: '-') : '-' }} • Stok: {{ $item->produk->stok }}</div><div class="price">Rp {{ number_format($item->produk->harga,0,',','.') }}</div></div><div class="item-side"><div class="qty"><button type="button" class="qty-minus">−</button><input class="qty-value" value="{{ $item->jumlah }}" readonly><button type="button" class="qty-plus">+</button></div><span class="subtotal">Subtotal: Rp {{ number_format($item->subtotal,0,',','.') }}</span></div></article>@endforeach</div></section><aside class="card summary"><h2>Ringkasan Belanja</h2><div class="summary-row"><span>Total Harga ({{ $keranjang->itemKeranjangs->count() }} Produk)</span><strong class="summary-total-value">Rp {{ number_format($total,0,',','.') }}</strong></div><div class="summary-row"><span>Diskon</span><strong>-Rp 0</strong></div><div class="summary-total"><strong>Total Pembayaran</strong><strong class="payment-total-value">Rp {{ number_format($total,0,',','.') }}</strong></div><a class="checkout-btn" href="{{ route('preview.checkout') }}">LANJUT KE CHECKOUT</a></aside></div></main>
<script>
function formatRupiah(value) {
    return 'Rp ' + Math.round(value).toLocaleString('id-ID');
}

document.querySelectorAll('.cart-item').forEach(function(item) {
    var input = item.querySelector('.qty-value');
    var minus = item.querySelector('.qty-minus');
    var plus = item.querySelector('.qty-plus');
    var subtotal = item.querySelector('.subtotal');
    var price = Number(item.dataset.price);
    var stock = Number(item.dataset.stock);

    function updateButtons() {
        var quantity = Number(input.value);
        minus.disabled = quantity <= 1;
        plus.disabled = quantity >= stock;
    }

    function updateSummary() {
        var total = 0;
        document.querySelectorAll('.cart-item').forEach(function(row) {
            total += Number(row.dataset.price) * Number(row.querySelector('.qty-value').value);
        });
        document.querySelector('.summary-total-value').textContent = formatRupiah(total);
        document.querySelector('.payment-total-value').textContent = formatRupiah(total);
    }

    minus.addEventListener('click', function() {
        var quantity = Number(input.value);
        if (quantity > 1) {
            quantity -= 1;
            input.value = quantity;
            subtotal.textContent = 'Subtotal: ' + formatRupiah(price * quantity);
            updateButtons();
            updateSummary();
        }
    });

    plus.addEventListener('click', function() {
        var quantity = Number(input.value);
        if (quantity < stock) {
            quantity += 1;
            input.value = quantity;
            subtotal.textContent = 'Subtotal: ' + formatRupiah(price * quantity);
            updateButtons();
            updateSummary();
        }
    });

    updateButtons();
});
</script>
</body>
</html>
