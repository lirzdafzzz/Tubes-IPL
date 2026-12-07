<style>
    .storefront-chrome {
        --chrome-orange: #d94f20;
        --chrome-orange-dark: #b83c15;
        --chrome-yellow: #f7d500;
        --chrome-teal: #6fc1d1;
    }

    .storefront-chrome .top-accent { height: 7px; background: var(--chrome-teal); }

    .storefront-chrome .site-header {
        background: rgba(255, 253, 250, .72);
        border-bottom: 1px solid rgba(38, 59, 67, .08);
    }

    .storefront-chrome .header-main {
        width: min(1240px, calc(100% - 48px));
        min-height: 82px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 180px minmax(180px, 1fr) auto;
        align-items: center;
        gap: 30px;
    }

    .storefront-chrome .brand {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        width: fit-content;
        color: #167f89;
        text-decoration: none;
    }

    .storefront-chrome .brand-mark {
        display: grid;
        width: 43px;
        height: 43px;
        place-items: center;
        border: 3px solid #79b96a;
        border-radius: 50% 50% 44% 42%;
        color: var(--chrome-orange);
        font-size: 25px;
        font-weight: 900;
        line-height: 1;
        transform: rotate(-8deg);
    }

    .storefront-chrome .brand-name {
        font-size: 19px;
        font-weight: 900;
        letter-spacing: -.8px;
    }

    .storefront-chrome .search-bar {
        display: flex;
        height: 43px;
        align-items: center;
        padding: 3px;
        border: 1px solid #d59b79;
        border-radius: 24px;
        background: #f3f0eb;
    }

    .storefront-chrome .search-bar input {
        width: 100%;
        min-width: 0;
        padding: 0 14px;
        border: 0;
        outline: 0;
        background: transparent;
        color: #263b43;
        font-size: 13px;
    }

    .storefront-chrome .search-bar button {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: #ed8200;
        color: #fff;
    }

    .storefront-chrome .search-bar svg { width: 17px; height: 17px; }

    .storefront-chrome .header-actions {
        display: flex;
        align-items: center;
        gap: 19px;
        color: #24769b;
    }

    .storefront-chrome .header-login {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #176f96;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .storefront-chrome .header-actions svg { width: 19px; height: 19px; }
    .storefront-chrome .header-login svg { width: 18px; height: 18px; }
    .storefront-chrome .header-decoration { display: inline-flex; color: #7395a6; }

    .storefront-chrome .category-nav {
        display: flex;
        min-height: 39px;
        justify-content: center;
        align-items: center;
        gap: clamp(20px, 4vw, 48px);
        padding: 0 20px 10px;
    }

    .storefront-chrome .category-nav a {
        color: var(--chrome-orange);
        font-size: 12px;
        letter-spacing: .15px;
        text-decoration: none;
        text-transform: uppercase;
    }

    .storefront-chrome .category-nav a:hover { color: var(--chrome-orange-dark); }

    .storefront-chrome .category-dots {
        display: flex;
        justify-content: center;
        gap: clamp(22px, 5vw, 52px);
        margin: 18px auto 20px;
    }

    .storefront-chrome .category-dot {
        display: grid;
        width: 63px;
        height: 63px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: var(--chrome-yellow);
        color: #6d5f00;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 3px 8px rgba(149, 124, 0, .08);
    }

    @media (max-width: 900px) {
        .storefront-chrome .header-main {
            width: min(100% - 32px, 720px);
            grid-template-columns: auto minmax(160px, 1fr) auto;
            gap: 16px;
        }

        .storefront-chrome .header-decoration { display: none; }
    }

    @media (max-width: 680px) {
        .storefront-chrome .header-main {
            grid-template-columns: 1fr auto;
            gap: 10px 14px;
            padding: 14px 0;
        }

        .storefront-chrome .brand-mark { width: 37px; height: 37px; font-size: 22px; }
        .storefront-chrome .brand-name { font-size: 17px; }
        .storefront-chrome .search-bar { grid-column: 1 / -1; grid-row: 2; }
        .storefront-chrome .header-actions { grid-column: 2; grid-row: 1; gap: 10px; }
        .storefront-chrome .category-nav {
            min-height: 38px;
            justify-content: flex-start;
            gap: 22px;
            overflow-x: auto;
            padding: 0 18px 11px;
            white-space: nowrap;
        }

        .storefront-chrome .category-dots { gap: clamp(12px, 5vw, 24px); margin-bottom: 15px; }
        .storefront-chrome .category-dot { width: 47px; height: 47px; font-size: 10px; }
    }

    @media (max-width: 390px) {
        .storefront-chrome .header-main { width: calc(100% - 24px); }
        .storefront-chrome .header-login { font-size: 11px; }
        .storefront-chrome .category-dots { gap: 10px; }
        .storefront-chrome .category-dot { width: 42px; height: 42px; }
    }
</style>

<div class="storefront-chrome">
    <div class="top-accent"></div>
    <header class="site-header">
        <div class="header-main">
            <a class="brand" href="{{ route('home') }}" aria-label="Kembali ke halaman utama">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span class="brand-name">{{ config('app.name') === 'Laravel' ? 'StyleHub' : config('app.name', 'StyleHub') }}</span>
            </a>

            <div class="search-bar" role="search">
                <input type="search" aria-label="Cari produk" placeholder="Cari gaya favoritmu...">
                <button type="button" aria-label="Cari">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                </button>
            </div>

            <div class="header-actions">
                <a class="header-login" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="7.5" r="3.5"></circle>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                    </svg>
                    Masuk
                </a>
                <span class="header-decoration" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M20.8 8.8c0 5.1-8.8 10.1-8.8 10.1S3.2 13.9 3.2 8.8A4.3 4.3 0 0 1 12 6.7a4.3 4.3 0 0 1 8.8 2.1Z"></path>
                    </svg>
                </span>
                <span class="header-decoration" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 8h16l-1 13H5L4 8Z"></path>
                        <path d="M8 8V6a4 4 0 0 1 8 0v2"></path>
                    </svg>
                </span>
            </div>
        </div>

        <nav class="category-nav" aria-label="Kategori produk">
            <a href="{{ route('home') }}">Wanita</a>
            <a href="{{ route('home') }}">Pria</a>
            <a href="{{ route('home') }}">Sports</a>
            <a href="{{ route('home') }}">Anak</a>
            <a href="{{ route('home') }}">Luxury</a>
            <a href="{{ route('home') }}">Beauty</a>
        </nav>
    </header>

    <div class="category-dots" aria-hidden="true">
        <span class="category-dot">W</span>
        <span class="category-dot">P</span>
        <span class="category-dot">S</span>
        <span class="category-dot">A</span>
        <span class="category-dot">B</span>
    </div>
</div>
