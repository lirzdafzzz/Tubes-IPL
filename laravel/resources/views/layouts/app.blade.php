
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CHO & CO - Fashion Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            width: 100%;
            overflow-x: hidden;
        }

        /* GARIS ATAS */
        .top-line {
            height: 8px;
            background-color: #8bcddd;
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 6px 3%;
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 9999;
            background-color: white;
        }

        /* LOGO */
        .logo {
            font-size: 18px;
            font-weight: 900;
            color: #75a747;
            letter-spacing: 1px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .logo a {
            color: inherit;
            text-decoration: none;
        }

        .logo span {
            color: #ed9636;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            align-items: center;
            flex: 1;
            width: auto;
            min-width: 100px;
            max-width: none;
            height: 30px;
            border: 1.5px solid #c38a53;
            border-radius: 30px;
            overflow: hidden;
            background: #faf7f5;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            padding: 0 12px;
            background: transparent;
            font-size: 11px;
        }

        .search-box button {
            width: 30px;
            min-width: 30px;
            height: 100%;
            border: none;
            background: #df8414;
            color: white;
            font-size: 12px;
            cursor: pointer;
        }

        /* MENU KANAN */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .header-actions a {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #46677a;
            text-decoration: none;
            font-size: 10px;
        }

        .header-actions i {
            font-size: 11px;
        }

        .header-actions a:hover {
            color: #df8414;
        }

        .header-actions form {
            margin: 0;
        }

        .header-actions button {
            padding: 0;
            border: 0;
            background: transparent;
            color: #46677a;
            font-size: 10px;
            cursor: pointer;
        }

        .header-actions button:hover {
            color: #df8414;
        }

        .notification-link {
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -7px;
            right: -9px;
            min-width: 15px;
            height: 15px;
            padding: 0 4px;
            border-radius: 999px;
            background: #d77b13;
            color: #fff;
            font-size: 9px;
            line-height: 15px;
            text-align: center;
        }

        /* MENU KATEGORI */
        .category-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            padding: 5px 8px 7px;
            border-bottom: 1px solid #ded8d4;
            position: sticky;
            top: 46px;
            z-index: 10000;
            background-color: white;
            overflow: visible;
        }

        .category-menu a {
            color: #98775e;
            text-decoration: none;
            font-size: 10px;
            white-space: nowrap;
        }

        .category-menu a:hover {
            color: #df8414;
        }

        .mega-menu-group {
            position: static;
        }

        .category-trigger {
            border: 0;
            padding: 0;
            background: transparent;
            color: #98775e;
            font-size: 10px;
            white-space: nowrap;
            cursor: pointer;
        }

        .category-trigger:hover,
        .mega-menu-group.is-open > .category-trigger,
        .category-trigger:focus-visible {
            color: #df8414;
        }

        .mega-menu-panel {
            position: absolute;
            top: 100%;
            left: 50%;
            z-index: 10001;
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            width: min(960px, calc(100vw - 32px));
            max-height: min(480px, calc(100vh - 130px));
            overflow: auto;
            transform: translateX(-50%);
            border-radius: 0 0 18px 18px;
            background: #fff;
            box-shadow: 0 18px 44px rgba(0, 0, 0, .2);
        }

        .mega-menu-panel[hidden],
        .mega-products-group[hidden] {
            display: none !important;
        }

        .mega-menu-heading {
            display: flex;
            grid-column: 1 / -1;
            align-items: center;
            gap: 16px;
            padding: 16px 20px 12px;
            border-bottom: 1px solid #eee8e2;
        }

        .mega-menu-heading h2 {
            margin: 0;
            color: #3e5e6d;
            font-size: 18px;
            font-weight: 700;
        }

        .mega-menu-heading a {
            color: #df8414;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .mega-menu-body {
            display: contents;
        }

        .mega-menu-sidebar {
            display: grid;
            align-content: start;
            gap: 4px;
            padding: 14px 10px;
            border-right: 1px solid #eee8e2;
            background: #faf8f6;
        }

        .mega-menu-tab {
            width: 100%;
            padding: 8px 10px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #5b5149;
            font-size: 11px;
            text-align: left;
            cursor: pointer;
        }

        .mega-menu-tab:hover,
        .mega-menu-tab[aria-selected="true"],
        .mega-menu-tab:focus-visible {
            background: #f1e7de;
            color: #ad6419;
        }

        .mega-products {
            min-width: 0;
            padding: 16px 20px;
        }

        .mega-products-group h3 {
            margin: 0 0 12px;
            color: #4a6571;
            font-size: 13px;
            font-weight: 700;
        }

        .mega-product-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 20px;
        }

        .mega-product-list a {
            padding: 8px 0;
            border-bottom: 1px solid #eee8e2;
            color: #5b5149;
            font-size: 11px;
            text-decoration: none;
        }

        .mega-product-list a:hover {
            color: #df8414;
        }

        /* LINGKARAN KATEGORI */
        .circle-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            padding: 8px 0;
        }

        .circle {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            background-color: #ffdb00;
            border-radius: 50%;
        }

        /* BANNER */
        .banner-section {
            width: 90%;
            max-width: 1200px;
            height: 220px;
            margin: 0 auto 24px;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
            background-color: #eee;
            overscroll-behavior: contain;
        }

        .banner-content {
            width: 100%;
            position: relative;
        }

        .banner-content img {
            display: block;
            width: 100%;
            height: auto;
        }

        /* TULISAN NEW & NOW */
        .banner-text {
            position: absolute;
            top: 30%;
            right: 30%;
            width: 50%;
            text-align: center;
            z-index: 5;
            pointer-events: none;
        }

        .banner-text h1 {
            color: #ffdf35;
            font-size: clamp(34px, 4vw, 64px);
            font-weight: 900;
            font-style: italic;
            line-height: 1;
            text-shadow: 2px 3px 4px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
        }

        .banner-text p {
            color: white;
            font-size: clamp(13px, 1.5vw, 18px);
            letter-spacing: 2px;
            text-align: center;
            margin-bottom: 15px;
            text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.4);
        }

        /* TOMBOL SHOP NOW */
        .shop-now-btn {
            position: absolute;
            top: 69%;
            left: 40%;
            z-index: 6;
            background: white;
            color: #292929;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            transition: 0.3s;
            white-space: nowrap;
        }

        .shop-now-btn:hover {
            background: #df8414;
            color: white;
            transform: scale(1.05);
        }

        /* SCROLLBAR BANNER */
        .banner-section::-webkit-scrollbar {
            width: 7px;
        }

        .banner-section::-webkit-scrollbar-thumb {
            background: #c38a53;
            border-radius: 10px;
        }

        .banner-section::-webkit-scrollbar-track {
            background: #e8e1dc;
        }

        /* LAPTOP KECIL / TABLET */
        @media (max-width: 1000px) {
            .header {
                gap: 12px;
            }

            .search-box {
                flex: 1;
            }

            .header-actions {
                gap: 10px;
            }
        }

        /* HP */
        @media (max-width: 600px) {
            .header {
                padding: 12px 4%;
                flex-wrap: wrap;
                gap: 12px;
            }

            .logo {
                font-size: 22px;
            }

            .search-box {
                flex: 1 1 100%;
                max-width: 100%;
                order: 3;
            }

            .header-actions {
                gap: 12px;
            }

            .header-actions a {
                font-size: 10px;
            }

            .category-menu {
                justify-content: flex-start;
                flex-wrap: wrap;
                overflow: visible;
                gap: 18px;
                top: 82px;
            }

            .mega-menu-panel {
                grid-template-columns: 132px minmax(0, 1fr);
                width: calc(100vw - 16px);
                max-height: calc(100vh - 150px);
                border-radius: 0 0 14px 14px;
            }

            .mega-menu-heading {
                padding: 16px 14px 12px;
            }

            .mega-menu-heading h2 {
                font-size: 18px;
            }

            .mega-menu-sidebar {
                padding: 12px 6px;
            }

            .mega-menu-tab {
                padding: 9px 6px;
                font-size: 11px;
            }

            .mega-products {
                padding: 16px 12px;
            }

            .mega-product-list {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .mega-product-list a {
                font-size: 11px;
            }

            .circle-section {
                gap: 15px;
            }

            .circle {
                width: 28px;
                height: 28px;
            }

            .banner-section {
                width: 96%;
                height: 220px;
            }

            .banner-text h1 {
                margin-bottom: 5px;
            }

            .banner-text p {
                margin-bottom: 8px;
                letter-spacing: 1px;
            }

            .shop-now-btn {
                padding: 5px 10px;
                font-size: 9px;
            }
        }

        .site-footer {
            margin-top: 40px;
            border-top: 1px solid #e3e3e3;
            background: #f7f7f5;
            color: #292929;
        }

        .site-footer__inner {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) repeat(2, minmax(0, 1fr));
            gap: 40px;
            width: min(1180px, calc(100% - 48px));
            margin: 0 auto;
            padding: 32px 0;
        }

        .site-footer__logo {
            display: inline-flex;
            margin-bottom: 12px;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .site-footer__logo span {
            color: #75a747;
        }

        .site-footer__logo strong {
            color: #ed9636;
        }

        .site-footer__brand > p {
            max-width: 440px;
            margin: 0 0 14px;
            color: #555;
            font-size: 13px;
            line-height: 1.6;
        }

        .site-footer h2 {
            margin: 4px 0 14px;
            color: #292929;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .site-footer__contact p {
            margin: 5px 0;
            color: #555;
            font-size: 12px;
        }

        .site-footer__items {
            display: grid;
            gap: 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .site-footer__items li {
            color: #555;
            font-size: 13px;
            line-height: 1.5;
        }

        .site-footer__bottom {
            padding: 12px 24px;
            border-top: 1px solid #e3e3e3;
            color: #666;
            font-size: 12px;
            text-align: center;
        }

        .site-footer__bottom p {
            margin: 0;
        }

        @media (max-width: 767px) {
            .site-footer__inner {
                grid-template-columns: 1fr;
                gap: 24px;
                width: calc(100% - 36px);
                padding: 28px 0 24px;
            }
        }
    </style>
</head>

<body>

    @php
        $megaMenus = [
            'wanita' => [
                'label' => 'WANITA',
                'groups' => [
                    'pakaian' => ['label' => 'Pakaian', 'products' => ['Blazer Kasual', 'Blazer Kasual Premium', 'Dress Musim Panas', 'Kemeja Linen Relaxed Fit', 'Celana Kulot Pleated Linen', 'Cardigan Rajut Cable Knit']],
                    'sepatu' => ['label' => 'Sepatu', 'products' => ['Sepatu Heels Wanita', 'Sepatu Loafer Kulit']],
                    'aksesoris' => ['label' => 'Aksesoris', 'products' => ['Sabuk Kulit Minimalis', 'Syal Rajut Hangat Musim Hujan']],
                    'tas' => ['label' => 'Tas', 'products' => ['Tote Bag Kanvas Tebal']],
                ],
            ],
            'pria' => [
                'label' => 'PRIA',
                'groups' => [
                    'pakaian' => ['label' => 'Pakaian', 'products' => ['Jaket Denim Vintage HD', 'Kaos Oversize Cotton Combed', 'Kemeja Flanel Kotak Klasik', 'Celana Chino Slim Tapered', 'Celana Cargo Streetwear']],
                    'sepatu' => ['label' => 'Sepatu', 'products' => ['Sepatu Loafer Kulit', 'Sepatu Sneakers Pria']],
                    'aksesoris' => ['label' => 'Aksesoris', 'products' => ['Topi Baseball Twill Polos', 'Sabuk Kulit Minimalis']],
                    'tas' => ['label' => 'Tas', 'products' => ['Tote Bag Kanvas Tebal']],
                ],
            ],
            'sports' => [
                'label' => 'SPORTS',
                'groups' => [
                    'sports-pria' => ['label' => 'Sports Pria', 'products' => ['Kaos Olahraga Dry Fit Pria', 'Celana Training Jogger', 'Jaket Windbreaker Olahraga']],
                    'sports-wanita' => ['label' => 'Sports Wanita', 'products' => ['Kaos Olahraga Dry Fit Wanita', 'Sepatu Lari Running', 'Topi Sport Baseball']],
                ],
            ],
            'anak' => [
                'label' => 'ANAK',
                'groups' => [
                    'pakaian' => ['label' => 'Pakaian', 'products' => ['Kaos Anak Cotton Combed', 'Kemeja Anak Flanel', 'Celana Anak Chino']],
                    'sepatu' => ['label' => 'Sepatu', 'products' => ['Sepatu Anak Sneakers']],
                    'aksesoris' => ['label' => 'Aksesoris', 'products' => ['Tas Anak Sekolah']],
                ],
            ],
            'luxury' => [
                'label' => 'LUXURY',
                'groups' => [
                    'tas-dompet' => ['label' => 'Tas & Dompet', 'products' => ['Tote Bag Kanvas Tebal']],
                    'aksesoris' => ['label' => 'Aksesoris', 'products' => ['Sabuk Kulit Minimalis']],
                    'sepatu' => ['label' => 'Sepatu', 'products' => ['Sepatu Loafer Kulit', 'Sepatu Heels Wanita']],
                    'pakaian' => ['label' => 'Pakaian', 'products' => ['Jaket Kulit Premium', 'Jaket Denim Trucker Wash']],
                ],
            ],
            'beauty' => [
                'label' => 'BEAUTY',
                'groups' => [
                    'skincare' => ['label' => 'Skincare', 'products' => ['Serum Wajah Vitamin C', 'Bedak Compact Natural']],
                    'haircare' => ['label' => 'Haircare', 'products' => ['Shampo Haircare Anti Rontok']],
                    'make-up' => ['label' => 'Make Up', 'products' => ['Lipstik Matte Tahan Lama', 'Kuas Makeup Set 8pcs', 'Parfum Floral 50ml']],
                ],
            ],
        ];
    @endphp

    <!-- GARIS ATAS -->
    <div class="top-line"></div>

    <!-- HEADER -->
    <header class="header">
        <div class="logo">
            <a href="{{ url('/') }}">CHO<span>&</span>CO</a>
        </div>

        <form class="search-box" action="{{ route('katalog.index') }}" method="GET">
            <input type="text" name="q" value="{{ $navbarSearch ?? '' }}" placeholder="It's Match Day!">
            <button type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <div class="header-actions">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">
                    <i class="bi bi-person-fill"></i>
                    Log in
                </a>
            @endauth

            <a href="{{ route('katalog.index') }}" aria-label="Favorit">
                <i class="bi bi-heart"></i>
            </a>

            <a href="{{ route('katalog.index') }}" class="notification-link" aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                @if (($unreadNotificationCount ?? 0) > 0)
                    <span class="notification-badge">{{ $unreadNotificationCount }}</span>
                @endif
            </a>

            <a href="{{ auth()->check() ? route('pembayaran.index') : route('katalog.index') }}" aria-label="Tas dan checkout">
                <i class="bi bi-bag"></i>
            </a>
        </div>
    </header>

    <!-- MENU KATEGORI -->
    <nav class="category-menu">
        @foreach ($megaMenus as $navKey => $menu)
            <div class="mega-menu-group" data-mega-menu>
                <button
                    class="category-trigger"
                    type="button"
                    aria-haspopup="true"
                    aria-expanded="false"
                    aria-controls="mega-panel-{{ $navKey }}"
                    data-mega-trigger>
                    {{ $menu['label'] }}
                </button>

                <section class="mega-menu-panel" id="mega-panel-{{ $navKey }}" role="region" aria-label="Menu {{ $menu['label'] }}" hidden>
                    <div class="mega-menu-heading">
                        <h2>{{ $menu['label'] }}</h2>
                        <a href="{{ route('katalog.index') }}">Belanja semua</a>
                    </div>

                    <div class="mega-menu-body">
                        <aside class="mega-menu-sidebar" role="tablist" aria-label="Kategori {{ $menu['label'] }}">
                            @foreach ($menu['groups'] as $groupKey => $group)
                                <button
                                    class="mega-menu-tab"
                                    type="button"
                                    role="tab"
                                    aria-controls="mega-products-{{ $navKey }}-{{ $groupKey }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    @if (!$loop->first) tabindex="-1" @endif
                                    data-mega-tab="{{ $navKey }}-{{ $groupKey }}">
                                    {{ $group['label'] }}
                                </button>
                            @endforeach
                        </aside>

                        <div class="mega-products">
                            @foreach ($menu['groups'] as $groupKey => $group)
                                <section
                                    class="mega-products-group"
                                    id="mega-products-{{ $navKey }}-{{ $groupKey }}"
                                    role="tabpanel"
                                    data-mega-products="{{ $navKey }}-{{ $groupKey }}"
                                    @if (!$loop->first) hidden @endif>
                                    <h3>{{ $group['label'] }}</h3>
                                    <div class="mega-product-list">
                                        @foreach ($group['products'] as $product)
                                            <a href="{{ route('katalog.index', ['q' => $product]) }}">{{ $product }}</a>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>
        @endforeach
    </nav>

    @yield('content')

    <footer class="site-footer">
        <div class="site-footer__inner">
            <section class="site-footer__brand" aria-label="Informasi CHO&CO">
                <a class="site-footer__logo" href="{{ url('/') }}" aria-label="CHO&CO - Beranda">
                    <span>CHO</span><strong>&CO</strong>
                </a>
                <p>
                    CHO&CO adalah pusat fashion dan lifestyle online untuk gaya sehari-hari. Temukan busana, sepatu,
                    tas, hingga skincare pilihan dari penjual lokal, dalam satu tempat.
                </p>
                <div class="site-footer__contact">
                    <p>E-mail: bantuan@choandco.example</p>
                    <p>Telepon: 0800-000-CHOCO</p>
                </div>
            </section>

            <section aria-labelledby="footer-services-title">
                <h2 id="footer-services-title">LAYANAN</h2>
                <ul class="site-footer__items">
                    <li>Bantuan</li>
                    <li>Hubungi Kami</li>
                    <li>Status Order</li>
                </ul>
            </section>

            <section aria-labelledby="footer-about-title">
                <h2 id="footer-about-title">TENTANG KAMI</h2>
                <ul class="site-footer__items">
                    <li>About Us</li>
                    <li>Syarat &amp; Ketentuan</li>
                    <li>Kebijakan Privasi</li>
                </ul>
            </section>
        </div>
        <div class="site-footer__bottom">
            <p>&copy; {{ date('Y') }} CHO&amp;CO. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const groups = Array.from(document.querySelectorAll('[data-mega-menu]'));
            const closeTimers = new WeakMap();

            const closeGroup = function (group) {
                const trigger = group.querySelector('[data-mega-trigger]');
                const panel = group.querySelector('.mega-menu-panel');

                window.clearTimeout(closeTimers.get(group));
                group.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                panel.hidden = true;
            };

            const openGroup = function (group) {
                groups.forEach(function (otherGroup) {
                    if (otherGroup !== group) {
                        closeGroup(otherGroup);
                    }
                });

                window.clearTimeout(closeTimers.get(group));
                group.classList.add('is-open');
                group.querySelector('[data-mega-trigger]').setAttribute('aria-expanded', 'true');
                group.querySelector('.mega-menu-panel').hidden = false;
            };

            const scheduleClose = function (group) {
                window.clearTimeout(closeTimers.get(group));
                closeTimers.set(group, window.setTimeout(function () {
                    closeGroup(group);
                }, 200));
            };

            const selectTab = function (group, selectedTab) {
                const selectedKey = selectedTab.dataset.megaTab;

                group.querySelectorAll('[data-mega-tab]').forEach(function (tab) {
                    const selected = tab === selectedTab;
                    tab.setAttribute('aria-selected', String(selected));
                    tab.tabIndex = selected ? 0 : -1;
                });

                group.querySelectorAll('[data-mega-products]').forEach(function (products) {
                    products.hidden = products.dataset.megaProducts !== selectedKey;
                });
            };

            groups.forEach(function (group) {
                const trigger = group.querySelector('[data-mega-trigger]');
                const tabs = Array.from(group.querySelectorAll('[data-mega-tab]'));

                group.addEventListener('pointerenter', function (event) {
                    if (event.pointerType !== 'touch') {
                        openGroup(group);
                    }
                });
                group.addEventListener('pointerleave', function (event) {
                    if (event.pointerType !== 'touch') {
                        scheduleClose(group);
                    }
                });
                group.addEventListener('focusin', function (event) {
                    if (event.target !== trigger) {
                        openGroup(group);
                    }
                });
                group.addEventListener('focusout', function (event) {
                    if (!group.contains(event.relatedTarget)) {
                        scheduleClose(group);
                    }
                });

                tabs.forEach(function (tab) {
                    tab.addEventListener('pointerenter', function () {
                        selectTab(group, tab);
                    });
                    tab.addEventListener('focus', function () {
                        selectTab(group, tab);
                    });
                    tab.addEventListener('click', function () {
                        selectTab(group, tab);
                    });
                    tab.addEventListener('keydown', function (event) {
                        const currentIndex = tabs.indexOf(tab);
                        let nextIndex = currentIndex;

                        if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                            nextIndex = (currentIndex + 1) % tabs.length;
                        } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                            nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
                        } else if (event.key === 'Home') {
                            nextIndex = 0;
                        } else if (event.key === 'End') {
                            nextIndex = tabs.length - 1;
                        } else {
                            return;
                        }

                        event.preventDefault();
                        tabs[nextIndex].focus();
                    });
                });

                trigger.addEventListener('click', function () {
                    openGroup(group);
                });
                trigger.addEventListener('keydown', function (event) {
                    if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        openGroup(group);
                        tabs[0]?.focus();
                    }
                });
                group.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closeGroup(group);
                        trigger.focus();
                    }
                });
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('[data-mega-menu]')) {
                    groups.forEach(closeGroup);
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
