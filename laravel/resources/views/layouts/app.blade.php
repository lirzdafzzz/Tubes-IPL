<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CHO & CO - Fashion Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --cho-bg: #f6f3ef;
            --cho-surface: #ffffff;
            --cho-blue: #3974a3;
            --cho-sky: #91cce0;
            --cho-green: #78a44a;
            --cho-orange: #e99a36;
            --cho-terracotta: #c87935;
            --cho-accent: #d77b13;
            --cho-brown: #a9562c;
            --cho-border: #e7d9ca;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--cho-bg);
            color: #2b2520;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-line {
            height: 14px;
            background: var(--cho-sky);
        }

        .cho-header {
            background: #f1eeeb;
            border-bottom: 1px solid var(--cho-border);
        }

        .cho-logo {
            font-size: 30px;
            font-weight: 900;
            color: var(--cho-green);
            line-height: 1;
            letter-spacing: -2px;
            text-decoration: none;
            white-space: nowrap;
        }

        .cho-logo span {
            color: var(--cho-orange);
        }

        .cho-search-box {
            display: flex;
            border: 2px solid var(--cho-terracotta);
            border-radius: 30px;
            overflow: hidden;
            background: #f8f5f2;
            height: 44px;
        }

        .cho-search-box input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            padding: 0 18px;
            font-size: 15px;
        }

        .cho-search-box button {
            width: 48px;
            border: none;
            background: var(--cho-accent);
            color: #fff;
            font-size: 18px;
        }

        .cho-search-box button:hover {
            background: #bf6a0e;
        }

        .cho-nav-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 24px;
            padding: 12px 16px;
            background: #f1eeeb;
            border-bottom: 1px solid var(--cho-border);
        }

        .cho-nav-links a {
            color: var(--cho-brown);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.4px;
            padding-bottom: 2px;
            border-bottom: 2px solid transparent;
        }

        .cho-nav-links a:hover,
        .cho-nav-links a.active {
            color: var(--cho-accent);
            border-bottom-color: var(--cho-accent);
        }

        .cho-header-actions a {
            color: var(--cho-blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .cho-header-actions a:hover {
            color: var(--cho-accent);
        }

        .cho-header-actions {
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .cho-header-actions .account-toggle {
            border: 0;
            background: transparent;
            color: var(--cho-blue);
            font-size: 14px;
            font-weight: 600;
        }

        .cho-header-actions .account-toggle:hover {
            color: var(--cho-accent);
        }

        .cho-nav-badge {
            min-width: 1.35rem;
        }

        .cho-header a:focus-visible,
        .cho-header button:focus-visible,
        .cho-header input:focus-visible,
        .cho-nav-links a:focus-visible {
            outline: 2px solid var(--cho-accent);
            outline-offset: 3px;
        }

        .btn-cho {
            background-color: var(--cho-accent);
            border-color: var(--cho-accent);
            color: #fff;
        }

        .btn-cho:hover {
            background-color: #bd6a0f;
            border-color: #bd6a0f;
            color: #fff;
        }

        .btn-outline-cho {
            border-color: var(--cho-terracotta);
            color: var(--cho-brown);
        }

        .btn-outline-cho:hover {
            background-color: var(--cho-terracotta);
            border-color: var(--cho-terracotta);
            color: #fff;
        }

        main {
            flex: 1;
            min-height: 65vh;
        }

        footer {
            background-color: #ede7df;
            border-top: 1px solid var(--cho-border);
            padding: 35px 20px;
            margin-top: 48px;
            color: #6b5d52;
            font-size: 14px;
        }

        .footer-title {
            font-weight: bold;
            letter-spacing: 1px;
            color: #2b2520;
        }

        .footer-link {
            color: #6b5d52;
            text-decoration: none;
        }

        .footer-link:hover {
            color: var(--cho-accent);
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="top-line"></div>

    <header class="cho-header py-3">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="{{ route('home') }}" class="cho-logo">
                CHO<span>&amp;</span>CO
            </a>

            <form class="cho-search-box flex-grow-1 mx-lg-3" style="max-width: 560px;" role="search" action="{{ route('katalog.index') }}" method="GET">
                <input
                    type="search"
                    name="search"
                    value="{{ $navbarSearch }}"
                    placeholder="Cari produk fashion, warna, kategori..."
                    aria-label="Cari produk">
                <button type="submit" title="Cari" aria-label="Cari produk">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>
            </form>

            <div class="cho-header-actions d-flex align-items-center gap-3">
                @auth
                    @if (auth()->user()->role === 'pembeli')
                        <a href="{{ route('katalog.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-grid" aria-hidden="true"></i>
                            <span>Katalog</span>
                        </a>
                        <a href="{{ route('cart.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Keranjang</span>
                            <span class="badge rounded-pill text-bg-danger cho-nav-badge" aria-label="Jumlah item keranjang: {{ $cartItemCount }}">{{ $cartItemCount }}</span>
                        </a>
                        <a href="{{ route('pembeli.pesanan.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-bag-check" aria-hidden="true"></i>
                            <span>Pesanan</span>
                        </a>
                        <a href="{{ route('notifikasis.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            <span>Notifikasi</span>
                            <span class="badge rounded-pill text-bg-danger cho-nav-badge" aria-label="Notifikasi belum dibaca: {{ $unreadNotificationCount }}">{{ $unreadNotificationCount }}</span>
                        </a>
                    @elseif (auth()->user()->role === 'penjual')
                        <a href="{{ route('penjual.dashboard') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-shop" aria-hidden="true"></i>
                            <span>Dashboard Penjual</span>
                        </a>
                        <a href="{{ route('penjual.pesanan.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-bag-check" aria-hidden="true"></i>
                            <span>Pesanan</span>
                        </a>
                        <a href="{{ route('notifikasis.index') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            <span>Notifikasi</span>
                            <span class="badge rounded-pill text-bg-danger cho-nav-badge" aria-label="Notifikasi belum dibaca: {{ $unreadNotificationCount }}">{{ $unreadNotificationCount }}</span>
                        </a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-1">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                            <span>Admin</span>
                        </a>
                    @endif

                    <div class="dropdown">
                        <button
                            class="account-toggle dropdown-toggle d-flex align-items-center gap-1"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Menu akun {{ auth()->user()->name }}">
                            <i class="bi bi-person-fill fs-5" aria-hidden="true"></i>
                            <span>Akun</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text">{{ auth()->user()->name }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('katalog.index') }}" class="d-flex align-items-center gap-1">
                        <i class="bi bi-grid" aria-hidden="true"></i>
                        <span>Katalog</span>
                    </a>
                    <a href="{{ route('login') }}" class="d-flex align-items-center gap-1">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <nav class="cho-nav-links" aria-label="Kategori produk">
        <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') && !request('kategori') ? 'active' : '' }}">SEMUA PRODUK</a>
        @foreach (['Wanita', 'Pria', 'Sports', 'Anak', 'Luxury', 'Beauty'] as $cat)
            <a href="{{ route('katalog.index', ['kategori' => $cat]) }}"
               class="{{ strcasecmp((string) request('kategori'), $cat) === 0 ? 'active' : '' }}">
                {{ strtoupper($cat) }}
            </a>
        @endforeach
    </nav>

    <main class="py-4">
        <div class="container">
            @include('components.alert')

            @yield('content')
        </div>

        @include('components.confirmation-modal')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5 class="footer-title">CHO &amp; CO</h5>
                    <p class="text-muted mb-0">
                        Temukan fashion dan lifestyle favoritmu hanya di CHO &amp; CO.
                    </p>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Navigasi</h6>
                    <a href="{{ route('home') }}" class="footer-link d-block">
                        Beranda
                    </a>
                    <a href="{{ route('katalog.index') }}" class="footer-link d-block">
                        Katalog
                    </a>
                    <a href="{{ url('/login') }}" class="footer-link d-block">
                        Akun
                    </a>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Informasi</h6>
                    <p class="text-muted mb-1">Fashion &amp; Lifestyle</p>
                    <p class="text-muted mb-0">Layanan E-Commerce</p>
                </div>
            </div>

            <hr>

            <p class="text-center text-muted mb-0">
                &copy; {{ date('Y') }} CHO &amp; CO Fashion Store. All Rights Reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
