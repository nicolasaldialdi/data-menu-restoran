@extends('layouts.app')

@section('title', $menu->nama_menu . ' — Detail Menu')

@push('styles')
<style>
    .detail-card {
        max-width: 720px;
        margin: 0 auto;
        background-color: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }

    .detail-img {
        width: 100%;
        max-height: 320px;
        object-fit: cover;
        display: block;
        background-color: var(--bg-soft);
    }

    .detail-placeholder {
        width: 100%;
        height: 220px;
        background-color: var(--bg-soft);
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border-bottom: 1px solid var(--border);
    }

    .detail-body {
        padding: 24px;
    }

    .detail-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
        font-size: 0.85rem;
        color: var(--ink-muted);
    }

    .detail-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--crimson);
        margin-bottom: 14px;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
</style>
@endpush

@section('content')
    <div class="detail-card">
        @if ($menu->gambar)
            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="detail-img">
        @else
            <div class="detail-placeholder">Foto Menu Belum Tersedia</div>
        @endif

        <div class="detail-body">
            <div class="detail-meta">
                <span>ID: <strong>#{{ $menu->id }}</strong></span>
                <span>&bull;</span>
                <span>Kategori: <strong>{{ $menu->kategori }}</strong></span>
                <span>&bull;</span>
                <span>Level Pedas: <strong>{{ $menu->level_pedas }}</strong></span>
            </div>

            <h1 style="font-size: 1.5rem; margin-bottom: 8px;">{{ $menu->nama_menu }}</h1>
            <div class="detail-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
            <p style="color: var(--ink-main);">{{ $menu->deskripsi }}</p>

            <div class="detail-actions">
                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('menus.destroy', $menu) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus menu {{ $menu->nama_menu }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
                <a href="{{ route('menus.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
@endsection