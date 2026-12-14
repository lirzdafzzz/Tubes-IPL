@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Profil {{ ucfirst($user->role) }}</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama</label>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if ($user->role === 'pembeli')
                            <div class="col-md-6">
                                <label class="form-label" for="tanggal_lahir">Tanggal lahir</label>
                                <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="form-control"
                                       value="{{ old('tanggal_lahir', optional($user->pembeli)->tanggal_lahir?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="alamat_pengiriman">Alamat pengiriman</label>
                                <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3"
                                          class="form-control @error('alamat_pengiriman') is-invalid @enderror">{{ old('alamat_pengiriman', optional($user->pembeli)->alamat_pengiriman) }}</textarea>
                                @error('alamat_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @elseif ($user->role === 'penjual')
                            <div class="col-md-6">
                                <label class="form-label" for="nama_toko">Nama toko</label>
                                <input id="nama_toko" name="nama_toko" type="text" class="form-control @error('nama_toko') is-invalid @enderror"
                                       value="{{ old('nama_toko', optional($user->penjual)->nama_toko) }}" required>
                                @error('nama_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="alamat_toko">Alamat penjual/toko</label>
                                <textarea id="alamat_toko" name="alamat_toko" rows="3"
                                          class="form-control @error('alamat_toko') is-invalid @enderror">{{ old('alamat_toko', optional($user->penjual)->alamat_toko) }}</textarea>
                                @error('alamat_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="deskripsi_toko">Deskripsi toko</label>
                                <textarea id="deskripsi_toko" name="deskripsi_toko" rows="3"
                                          class="form-control">{{ old('deskripsi_toko', optional($user->penjual)->deskripsi_toko) }}</textarea>
                            </div>
                        @endif

                        <div class="col-12">
                            <label class="form-label" for="foto">Foto profil</label>
                            @if ($user->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto profil"
                                         style="width:80px;height:80px;object-fit:cover;border-radius:50%;">
                                </div>
                            @endif
                            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('foto') is-invalid @enderror">
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">Simpan perubahan</button>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
