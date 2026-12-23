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
        }

        footer {
            background-color: #ede7df;
            border-top: 1px solid var(--cho-border);
            padding: 20px;
            margin-top: 48px;
            text-align: center;
            color: #6b5d52;
            font-size: 14px;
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

            <form class="cho-search-box flex-grow-1 mx-lg-3" style="max-width: 560px;" action="{{ route('katalog.index') }}" method="GET">
                <input
                    type="search"
                    name="search"
                    value="{{ request('search', request('q')) }}"
                    placeholder="Cari produk fashion, warna, kategori..."
                    aria-label="Cari produk">
                <button type="submit" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <div class="cho-header-actions d-flex flex-wrap align-items-center gap-3">
                <a href="{{ route('katalog.index') }}" class="d-flex align-items-center gap-1">
                    <i class="bi bi-grid"></i>
                    <span>Katalog</span>
                </a>
                <a href="{{ route('penjual.dashboard') }}" class="d-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle bg-white">
                    <i class="bi bi-shop"></i>
                    <span>Dashboard Penjual</span>
                </a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-dark-subtle bg-white">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a href="{{ route('admin.moderasi.index') }}" class="d-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-secondary-subtle bg-white">
                            <i class="bi bi-shield-check"></i>
                            <span>Moderasi Admin</span>
                        </a>
                    @endif
                    <a href="{{ route('cart.index') }}" title="Keranjang">
                        <i class="bi bi-bag fs-5"></i>
                    </a>
                    <a href="{{ route('profil.edit') }}" class="d-flex align-items-center gap-1" title="Profil">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.moderasi.index') }}" class="d-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-secondary-subtle bg-white">
                        <i class="bi bi-shield-check"></i>
                        <span>Moderasi Admin</span>
                    </a>
                    <a href="{{ route('login') }}" class="d-flex align-items-center gap-1" title="Masuk">
                        <i class="bi bi-person-fill fs-5"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <nav class="cho-nav-links">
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
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        <p class="mb-0">&copy; {{ date('Y') }} CHO &amp; CO Fashion Store. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
