@extends('layouts.app')

@section('title', 'Notifikasi | CHO & CO')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Notifikasi</h1>
            <p class="text-muted mb-0">
                {{ $unreadCount }} notifikasi belum dibaca
            </p>
        </div>

        @if ($unreadCount > 0)
            <form action="{{ route('notifikasis.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-cho">
                    Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    @forelse ($notifikasis as $notifikasi)
        <article class="card mb-3 {{ $notifikasi->status_baca ? 'border-light' : 'border-warning' }}">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge text-bg-secondary">
                            {{ ucfirst(str_replace('_', ' ', $notifikasi->jenis_notifikasi)) }}
                        </span>
                        @if ($notifikasi->status_baca)
                            <span class="badge text-bg-light">Sudah dibaca</span>
                        @else
                            <span class="badge text-bg-warning">Belum dibaca</span>
                        @endif
                    </div>
                    <p class="mb-2">{{ $notifikasi->isi_pesan }}</p>
                    <time class="small text-muted" datetime="{{ $notifikasi->tanggal_kirim?->toIso8601String() }}">
                        {{ format_tanggal($notifikasi->tanggal_kirim) }}
                        {{ $notifikasi->tanggal_kirim?->format('H:i') }}
                    </time>
                </div>

                @if (! $notifikasi->status_baca)
                    <form action="{{ route('notifikasis.read', $notifikasi->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-cho">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                Belum ada notifikasi.
            </div>
        </div>
    @endforelse

    @include('components.pagination', ['paginator' => $notifikasis])
@endsection
