
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #263b2b;
        }

        .cart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .product-image {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
        }

        .total-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }

        .btn-checkout {
            background: #263b2b;
            color: white;
        }

        .btn-checkout:hover {
            background: #3d5943;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">TUBES IPL</a>
        <span class="text-white">Keranjang Belanja</span>
    </div>
</nav>

<div class="container py-5">

    <h3 class="fw-bold mb-4">Keranjang Belanja</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="cart-container">

        @if($keranjang->itemKeranjangs->isEmpty())

            <div class="text-center py-5">
                <h5>Keranjang masih kosong</h5>
                <p class="text-muted">
                    Yuk, pilih produk yang ingin kamu beli!
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($keranjang->itemKeranjangs as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->produk->gambar)
                                            <img
                                                src="{{ asset('storage/' . $item->produk->gambar) }}"
                                                class="product-image"
                                                alt="{{ $item->produk->nama_produk }}"
                                            >
                                        @else
                                            <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                <small>No Image</small>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $item->produk->nama_produk }}</strong>
                                            <div class="text-muted small">
                                                {{ $item->produk->kategori }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('cart.update', $item->id) }}"
                                        method="POST"
                                        class="d-flex gap-2"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="number"
                                            name="jumlah"
                                            value="{{ $item->jumlah }}"
                                            min="1"
                                            max="{{ $item->produk->stok }}"
                                            class="form-control"
                                            style="width: 80px"
                                            required
                                        >

                                        <button class="btn btn-sm btn-outline-success">
                                            Update
                                        </button>
                                    </form>
                                </td>

                                <td class="fw-bold">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('cart.hapus', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="total-box">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Belanja</span>
                            <strong class="fs-5">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <a
                            href="{{ route('checkout.index') }}"
                            class="btn btn-checkout w-100"
                        >
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>

        @endif

    </div>
</div>

</body>
</html>
