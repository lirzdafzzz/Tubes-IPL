
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Fashion Store')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #222 !important;
        }

        .navbar {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .nav-link {
            color: #333;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #b76e79;
        }

        .search-box {
            border-radius: 20px;
        }

        .icon-link {
            color: #333;
            font-size: 21px;
            margin-left: 18px;
            text-decoration: none;
        }

        .icon-link:hover {
            color: #b76e79;
        }

        footer {
            background-color: #f8f8f8;
            padding: 25px;
            margin-top: 50px;
            text-align: center;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand" href="{{ url('/') }}">
                FASHION STORE
            </a>

            <!-- Tombol Mobile -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <!-- Menu Kategori -->
                <ul class="navbar-nav ms-4 me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Wanita</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Pria</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Aksesoris</a>
                    </li>
                </ul>

                <!-- Kolom Pencarian -->
                <form class="d-flex" role="search" action="{{ url('/') }}" method="GET">
                    <input
                        class="form-control search-box"
                        type="search"
                        name="q"
                        placeholder="Cari produk..."
                        aria-label="Cari produk">
                    <button class="btn btn-outline-dark ms-2" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <!-- Ikon Akun dan Keranjang -->
                <div class="d-flex align-items-center">
                    <a href="{{ url('/login') }}" class="icon-link" title="Akun">
                        <i class="bi bi-person-circle"></i>
                    </a>

                    <a href="#" class="icon-link" title="Keranjang">
                        <i class="bi bi-cart3"></i>
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <p class="mb-0">
            &copy; {{ date('Y') }} Fashion Store. All Rights Reserved.
        </p>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
