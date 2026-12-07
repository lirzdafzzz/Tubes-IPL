
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TUBES IPL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #263b2b;
        }

        .checkout-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .btn-order {
            background: #263b2b;
            color: white;
        }

        .btn-order:hover {
            background: #3d5943;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">TUBES IPL</a>
        <span class="text-white">Checkout</span>
    </div>
</nav>

<div class="container py-5">

    <h3 class="fw-bold mb-4">Checkout Pesanan</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="row g-4">

        <div class="col-md-7">
            <div class="checkout-card">

                <h5 class="fw-bold mb-4">Alamat Pengiriman</h5>

                <form action="{{ route('checkout.proses') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">
                            Nama Penerima
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ Auth::user()->name }}"
                            disabled
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Alamat Lengkap
                        </label>

                        <textarea
                            name="alamat_pengiriman"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan alamat lengkap pengiriman..."
                            required
                        >{{ old('alamat_pengiriman', $alamat) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-order w-100">
                        Buat Pesanan
                    </button>

                </form>

                <a href="{{ route('cart.index') }}"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Kembali ke Keranjang
                </a>

            </div>
        </div>

        <div class="col-md-5">
            <div class="checkout-card">

                <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                @foreach($keranjang->itemKeranjangs as $item)
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{ $item->produk->nama_produk }}</strong>
                            <div class="text-muted small">
                                {{ $item->jumlah }} ×
                                Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                            </div>
                        </div>

                        <strong>
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total Pembayaran</strong>
                    <strong class="fs-5">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
