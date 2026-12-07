<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - StyleHub</title>
    <style>
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            place-items: center;
            margin: 0;
            padding: 24px;
            background: #eeebe5;
            color: #263b43;
            font-family: Arial, Helvetica, sans-serif;
        }
        main {
            width: min(100%, 520px);
            padding: 42px;
            border-top: 6px solid #6fc1d1;
            border-radius: 10px;
            background: #fffdfa;
            box-shadow: 0 12px 30px rgba(38, 59, 67, .1);
        }
        .brand { margin: 0 0 30px; color: #167f89; font-size: 19px; font-weight: 900; }
        h1 { margin: 0 0 12px; font-size: 28px; }
        p { color: #718087; line-height: 1.6; }
        .role {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff4bc;
            color: #725e00;
            font-size: 13px;
            font-weight: 700;
        }
        button {
            width: 100%;
            min-height: 45px;
            margin-top: 22px;
            border: 0;
            border-radius: 24px;
            background: #d94f20;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 800;
        }
        button:hover { background: #b83c15; }
        @media (max-width: 480px) { main { padding: 30px 24px; } }
    </style>
</head>
<body>
    <main>
        <p class="brand">StyleHub</p>
        <h1>Selamat datang, {{ Auth::user()->name }}!</h1>
        <p>Anda sudah masuk sebagai <span class="role">{{ ucfirst(Auth::user()->role) }}</span>.</p>
        <p>Dashboard untuk role ini belum tersedia. Anda bisa keluar sekarang dan masuk kembali kapan saja.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar dari akun</button>
        </form>
    </main>
</body>
</html>
