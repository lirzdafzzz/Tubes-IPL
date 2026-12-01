<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 2px;
        }

        .hero {
            background: #f3e9e5;
            padding: 75px 40px;
            border-radius: 12px;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .category-card {
            background: #f5f1ef;
            padding: 45px 15px;
            text-align: center;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand" href="/">FASHION STORE</a>

        <div class="d-flex gap-3 align-items-center">
            <a href="/" class="text-dark text-decoration-none">Beranda</a>
            <a href="#" class="text-dark text-decoration-none">Wanita</a>
            <a href="#" class="text-dark text-decoration-none">Pria</a>
            <a href="#" class="text-dark text-decoration-none">Aksesoris</a>
        </div>

        <form class="d-flex mx-3">
            <input class="form-control" type="search" placeholder="Cari produk...">
        </form>

        <div class="d-flex gap-3">
            <a href="#" class="text-dark text-decoration-none">👤</a>
            <a href="#" class="text-dark text-decoration-none">🛒</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <section class="hero">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1>Temukan Gaya Terbaikmu</h1>
                <p class="mt-3">
                    Lengkapi penampilanmu dengan koleksi fashion
                    terbaru dan pilihan terbaik.
                </p>
                <a href="#kategori" class="btn btn-dark mt-2">
                    Jelajahi Sekarang
                </a>
            </div>
            <div class="col-md-5 text-center">
                <h2>NEW COLLECTION</h2>
                <p>Fashion & Lifestyle</p>
            </div>
        </div>
    </section>

    <section id="kategori" class="mt-5">
        <h3 class="fw-bold mb-4">Kategori Unggulan</h3>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="category-card">Fashion Wanita</div>
            </div>

            <div class="col-md-4">
                <div class="category-card">Fashion Pria</div>
            </div>

            <div class="col-md-4">
                <div class="category-card">Aksesoris</div>
            </div>
        </div>
    </section>

</div>

<footer class="text-center py-4 mt-5 bg-light">
    <p class="mb-0">© 2026 Fashion Store</p>
</footer>

</body>
</html>
