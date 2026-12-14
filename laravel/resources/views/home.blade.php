
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHO & CO - Fashion Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1eeeb;
            font-family: Arial, sans-serif;
        }

        .top-line {
            height: 18px;
            background: #91cce0;
        }

        .header {
            padding: 18px 25px 10px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .logo {
            width: 165px;
            font-size: 35px;
            font-weight: 900;
            color: #78a44a;
            line-height: 1;
            letter-spacing: -3px;
        }

        .logo span {
            color: #e99a36;
        }

        .search-box {
            flex: 1;
            display: flex;
            border: 2px solid #c87935;
            border-radius: 30px;
            overflow: hidden;
            background: #f8f5f2;
            height: 46px;
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            padding: 0 20px;
            font-size: 16px;
        }

        .search-box button {
            width: 48px;
            border: none;
            background: #d77b13;
            color: white;
            font-size: 21px;
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 25px;
            color: #3974a3;
            white-space: nowrap;
        }

        .header-icons a {
            color: #3974a3;
            text-decoration: none;
            font-size: 17px;
        }

        .header-icons i {
            font-size: 20px;
        }

        .category-menu {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 15px;
            border-bottom: 1px solid #e7d9ca;
        }

        .category-menu a {
            color: #a9562c;
            text-decoration: none;
            font-size: 17px;
            font-weight: 500;
        }

        .category-circles {
            display: flex;
            justify-content: center;
            gap: 65px;
            padding: 25px 0;
        }

        .circle {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #ffdb00;
        }

        .banner {
            max-width: 1120px;
            height: 390px;
            margin: 0 auto 35px;
            position: relative;
            overflow: hidden;
            background: #80b8d0;
        }

        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
        }

        .banner-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #ffda50;
            text-shadow: 1px 2px 4px #555;
        }

        .banner-content h1 {
            font-size: 65px;
            line-height: 0.95;
            font-weight: 900;
            font-style: italic;
        }

        .banner-content p {
            color: white;
            font-size: 18px;
            letter-spacing: 2px;
        }

        .shop-button {
            background: white;
            color: #333;
            border: none;
            border-radius: 30px;
            padding: 12px 28px;
            font-weight: bold;
        }

        .arrow {
            position: absolute;
            top: 45%;
            right: 15px;
            color: #2876ae;
            font-size: 45px;
        }

        @media (max-width: 768px) {
            .header {
                flex-wrap: wrap;
                gap: 12px;
            }

            .logo {
                width: 100%;
            }

            .category-menu {
                gap: 15px;
                flex-wrap: wrap;
            }

            .category-menu a {
                font-size: 13px;
            }

            .category-circles {
                gap: 15px;
            }

            .circle {
                width: 45px;
                height: 45px;
            }

            .banner {
                height: 260px;
                margin: 0 12px;
            }

            .banner-content h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

<div class="top-line"></div>

<header class="header">
    <a href="{{ route('home') }}" class="logo text-decoration-none">
        CHO<span>&</span>CO
    </a>

    <form class="search-box" action="{{ route('katalog.index') }}" method="GET">
        <input type="search" name="search" placeholder="It's Match Day!">
        <button type="submit">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <div class="header-icons">
        <a href="{{ route('katalog.index') }}"><i class="bi bi-grid"></i> Katalog</a>
        <a href="{{ route('penjual.dashboard') }}"><i class="bi bi-shop"></i> Dashboard Penjual</a>
        <a href="{{ url('/login') }}"><i class="bi bi-person-fill"></i> Log in</a>
        <a href="#"><i class="bi bi-heart"></i></a>
        <a href="#"><i class="bi bi-bag"></i></a>
    </div>
</header>

<nav class="category-menu">
    <a href="{{ route('katalog.index', ['kategori' => 'Wanita']) }}">WANITA</a>
    <a href="{{ route('katalog.index', ['kategori' => 'Pria']) }}">PRIA</a>
    <a href="{{ route('katalog.index', ['kategori' => 'Sports']) }}">SPORTS</a>
    <a href="{{ route('katalog.index', ['kategori' => 'Anak']) }}">ANAK</a>
    <a href="{{ route('katalog.index', ['kategori' => 'Luxury']) }}">LUXURY</a>
    <a href="{{ route('katalog.index', ['kategori' => 'Beauty']) }}">BEAUTY</a>
</nav>

<section class="category-circles">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
</section>

<section class="banner">

    <img
        src="https://cdn.shopify.com/s/files/1/1370/5159/files/AUS-Desktop-Homepage_01_1500x.progressive.jpg?v=1629700238"
        alt="Summer Fashion Collection"
    >

    <div class="banner-content">
        <h1>NEW<br>& NOW</h1>
        <p>UPGRADE YOUR<br>SUMMER WARDROBE</p>
        <a href="{{ route('katalog.index') }}" class="shop-button text-decoration-none d-inline-block">
            SHOP NOW &gt;
        </a>
    </div>

    <div class="arrow">
        <i class="bi bi-chevron-right"></i>
    </div>

</section>

</body>
</html>
