<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CHO & CO - Fashion & Lifestyle')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #222;
        }

        .navbar {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #222 !important;
        }

        .navbar-brand span {
            color: #b76e79;
        }

        .nav-link {
            color: #333;
            font-weight: 500;
            margin-right: 8px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #b76e79;
        }

        .search-box {
            border-radius: 20px;
            min-width: 190px;
        }

        .navbar-search {
            flex: 0 1 270px;
        }

        .navbar-search .search-box {
            flex: 1 1 auto;
            width: 1%;
        }

        .navbar-actions {
            gap: 1.125rem;
            margin-left: 1.125rem;
        }

        .icon-link {
            position: relative;
            color: #333;
            font-size: 21px;
            text-decoration: none;
        }

        .icon-link:hover {
            color: #b76e79;
        }

        .navbar a:focus-visible,
        .navbar button:focus-visible,
        .navbar input:focus-visible {
            outline: 2px solid #b76e79;
            outline-offset: 3px;
        }

        .notification-badge,
        .cart-badge {
            position: absolute;
            top: -7px;
            right: -9px;
            font-size: 10px;
            background: #b76e79;
            color: white;
            border-radius: 50%;
            padding: 3px 5px;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                padding-top: 0.5rem;
            }

            .navbar-search {
                flex: 0 0 100%;
                width: 100%;
                margin-top: 0.75rem;
            }

            .navbar-search .search-box {
                min-width: 0;
            }

            .navbar-actions {
                gap: 1.25rem;
                margin: 0.75rem 0 0;
            }
        }

        main {
            min-height: 65vh;
        }

        footer {
            background-color: #f8f5f4;
            padding: 35px 20px;
            margin-top: 50px;
        }

        .footer-title {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .footer-link {
            color: #555;
            text-decoration: none;
        }

        .footer-link:hover {
            color: #b76e79;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ url('/') }}">
                CHO <span>&</span> CO
            </a>

            <!-- TOMBOL MOBILE -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <!-- MENU NAVIGASI -->
                <ul class="navbar-nav ms-lg-4 me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/?kategori=Wanita') }}">
                            Wanita
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/?kategori=Pria') }}">
                            Pria
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/?kategori=Aksesoris') }}">
                            Aksesoris
                        </a>
                    </li>
                </ul>

                <!-- PENCARIAN -->
                <form class="navbar-search d-flex" role="search"
                    action="{{ url('/') }}" method="GET">

                    <input
                        class="form-control search-box"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari produk..."
                        aria-label="Cari produk">

                    <button class="btn btn-outline-dark ms-2" type="submit"
                        aria-label="Cari produk">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>
                </form>

                <!-- AKUN, NOTIFIKASI, KERANJANG -->
                <div class="navbar-actions d-flex align-items-center">

                    <a href="{{ url('/login') }}"
                        class="icon-link" title="Akun" aria-label="Akun">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                    </a>

                    <a href="#"
                        class="icon-link" title="Notifikasi" aria-label="Notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        <span class="notification-badge">0</span>
                    </a>

                    <a href="#"
                        class="icon-link" title="Keranjang" aria-label="Keranjang">
                        <i class="bi bi-cart3" aria-hidden="true"></i>
                        <span class="cart-badge">0</span>
                    </a>

                </div>
            </div>
        </div>
    </nav>

   
<!-- KONTEN HALAMAN -->
<main>
    <div class="container pt-3">
        @include('components.alert')
    </div>

    @yield('content')

    @include('components.confirmation-modal')
</main>


    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <h5 class="footer-title">CHO & CO</h5>
                    <p class="text-muted mb-0">
                        Temukan fashion dan lifestyle favoritmu
                        hanya di CHO & CO.
                    </p>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Navigasi</h6>
                    <a href="{{ url('/') }}" class="footer-link d-block">
                        Beranda
                    </a>
                    <a href="{{ url('/login') }}" class="footer-link d-block">
                        Akun
                    </a>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Informasi</h6>
                    <p class="text-muted mb-1">Fashion & Lifestyle</p>
                    <p class="text-muted mb-0">Layanan E-Commerce</p>
                </div>

            </div>

            <hr>

            <p class="text-center text-muted mb-0">
                &copy; {{ date('Y') }} CHO & CO. All Rights Reserved.
            </p>
        </div>
    </footer>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
