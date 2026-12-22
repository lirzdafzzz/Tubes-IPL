@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1>Buat akun</h1>
    <p class="auth-intro">Daftar untuk menemukan atau menawarkan gaya favorit.</p>

    @if ($errors->any())
        <div class="form-error" role="alert">
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama lengkap">
        @error('name')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
        @error('email')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <label for="role">Daftar sebagai</label>
        <select id="role" name="role" required>
            <option value="pembeli" @selected(old('role', 'pembeli') === 'pembeli')>Pembeli</option>
            <option value="penjual" @selected(old('role') === 'penjual')>Penjual</option>
        </select>
        @error('role')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <div class="field-group" id="buyer-fields">
            <label for="tanggal_lahir">Tanggal lahir (opsional)</label>
            <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}">

            <label for="alamat_pengiriman">Alamat pengiriman (opsional)</label>
            <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3">{{ old('alamat_pengiriman') }}</textarea>
        </div>

        <div class="field-group" id="seller-fields">
            <label for="nama_toko">Nama toko</label>
            <input id="nama_toko" name="nama_toko" type="text" value="{{ old('nama_toko') }}" placeholder="Nama toko Anda">
            @error('nama_toko')
                <p class="error field-error">{{ $message }}</p>
            @enderror

            <label for="deskripsi_toko">Deskripsi toko (opsional)</label>
            <textarea id="deskripsi_toko" name="deskripsi_toko" rows="3">{{ old('deskripsi_toko') }}</textarea>
        </div>

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
        @error('password')
            <p class="error field-error">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Konfirmasi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi">

        <button class="submit-button" type="submit">Buat akun</button>
    </form>

    <p class="form-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>

    <script>
        const roleSelect = document.getElementById('role');
        const buyerFields = document.getElementById('buyer-fields');
        const sellerFields = document.getElementById('seller-fields');
        const storeName = document.getElementById('nama_toko');

        function updateRoleFields() {
            const isSeller = roleSelect.value === 'penjual';
            buyerFields.hidden = isSeller;
            sellerFields.hidden = !isSeller;
            storeName.required = isSeller;
        }

        roleSelect.addEventListener('change', updateRoleFields);
        updateRoleFields();
    </script>
@endsection
