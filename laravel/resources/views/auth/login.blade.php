@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>
    <p class="auth-intro">Senang bertemu kembali. Masuk untuk melanjutkan belanja.</p>

    @if ($errors->any())
        <div class="form-error" role="alert">
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
        @error('email')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
        @error('password')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <label class="remember-row">
            <input name="remember" type="checkbox" value="1">
            Ingat saya
        </label>

        <button class="submit-button" type="submit">Masuk</button>
    </form>

    <p class="form-link">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection
