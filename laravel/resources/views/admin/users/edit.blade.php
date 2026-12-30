@extends('layouts.app')

@section('title', 'Ubah Pengguna - Dashboard Admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 fw-bold mb-0">Ubah Data Pengguna</h1>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Role (Hanya Baca)</label>
                                <input type="text" class="form-control text-capitalize bg-light" value="{{ $user->role }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status Akun</label>
                                @if (auth()->id() === $user->id)
                                    <input type="hidden" name="status" value="{{ $user->status }}">
                                    <input type="text" class="form-control text-capitalize bg-light" value="{{ $user->status }} (Akun sendiri)" readonly>
                                @else
                                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="aktif" {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ old('status', $user->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        @if ($user->role === 'admin')
                            <div class="mb-4 p-3 rounded-3 bg-light border">
                                <label for="jabatan" class="form-label fw-semibold">Jabatan Admin (Tabel admins)</label>
                                <input
                                    type="text"
                                    id="jabatan"
                                    name="jabatan"
                                    value="{{ old('jabatan', $user->admin->jabatan ?? '') }}"
                                    class="form-control @error('jabatan') is-invalid @enderror"
                                    placeholder="Contoh: Super Admin / Moderator Katalog">
                                @error('jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Perubahan jabatan disimpan ke tabel <code>admins</code>.</div>
                            </div>
                        @endif

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-dark px-4">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
