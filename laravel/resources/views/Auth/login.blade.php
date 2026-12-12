
@extends('layouts.app')

@section('title', 'Masuk - CHO & CO Fashion Store')

@push('styles')
<style>
    .login-page {
        width: 100%;
        min-height: 580px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 55px 15px;
    }

    .login-card {
        width: 100%;
        max-width: 590px;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 22px;
        padding: 35px 55px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .login-card h1 {
        font-size: 27px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 8px;
    }

    .login-description {
        font-size: 14px;
        color: #777;
        text-align: center;
        margin-bottom: 28px;
    }

    .login-card label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .login-card .form-control {
        height: 45px;
        border-radius: 9px;
        font-size: 14px;
        padding: 10px 14px;
        margin-bottom: 18px;
    }

    .login-card .form-check {
        margin-bottom: 20px;
    }

    .login-card .form-check-label {
        font-size: 13px;
        font-weight: 400;
    }

    .login-card .btn-login {
        width: 100%;
        height: 45px;
        border-radius: 25px;
        background: #222;
        color: white;
        border: none;
        font-size: 14px;
        font-weight: 600;
    }

    .login-card .btn-login:hover {
        background: #d77b13;
    }

    .login-card hr {
        margin: 25px 0;
    }

    .demo-account {
        background: #f8f7f5;
        border: 1px solid #eae4dc;
        border-radius: 10px;
        padding: 14px;
        font-size: 12px;
        line-height: 1.9;
    }

    @media(max-width: 600px) {
        .login-page {
            padding: 30px 10px;
        }

        .login-card {
            padding: 28px 22px;
        }
    }
</style>
@endpush

@section('content')
<div class="login-page">
    <div class="login-card">

        <h1>Masuk ke Akun</h1>
        <p class="login-description">
            Gunakan akun terdaftar untuk mengakses fitur sesuai peran.
        </p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="nama@contoh.com"
                    required
                    autofocus>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required>

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember">

                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <hr>

        <div class="demo-account">
            <strong>Akun Demo Seeder (Password: <code>password</code>)</strong>
            <div>Admin: <code>admin@demo.test</code></div>
            <div>Penjual: <code>penjual@demo.test</code></div>
            <div>Pembeli: <code>pembeli@demo.test</code></div>
        </div>

    </div>
</div>
@endsection
