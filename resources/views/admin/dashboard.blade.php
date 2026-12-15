@extends('layouts.admin')

@section('title', 'Dashboard Admin — Wok & Chopstick')

@section('content')
@php
    $totalMenus = $menus->count();
    $categoryList = isset($categories) && count($categories) > 0
        ? collect($categories)
        : $menus->pluck('kategori')->filter()->unique()->values();
    $totalCategories = $categoryList->count();
    $spicyMenus = $menus->filter(function ($item) {
        return stripos((string) $item->level_pedas, 'tidak') === false && trim((string) $item->level_pedas) !== '';
    })->count();
    $avgPrice = $totalMenus > 0 ? (int) round($menus->avg('harga')) : 0;
    $latestMenus = $menus->take(5);
@endphp

<style>
    .hero-panel {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #270909 0%, #651212 58%, #8c1a1a 100%);
        border: 1px solid rgba(234, 179, 8, 0.45);
        border-radius: 15px;
        padding: 24px 26px;
        margin-bottom: 24px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .hero-panel::after {
        content: "";
        position: absolute;
        top: -55px;
        right: -55px;
        width: 195px;
        height: 195px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(253, 224, 71, 0.16), transparent 70%);
        pointer-events: none;
    }

    .hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 217, 102, 0.16);
        color: #fde047;
        border: 1px solid rgba(253, 224, 71, 0.35);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 11px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .hero-panel h1 {
        font-size: 1.72rem;
        color: #ffffff;
        margin-bottom: 6px;
        font-weight: 700;
    }

    .hero-panel p {
        font-size: 0.9rem;
        color: #fff2d6;
        max-width: 720px;
        line-height: 1.6;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.12rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 14px;
    }

    .section-title::before {
        content: "";
        width: 4px;
        height: 18px;
        border-radius: 999px;
        background: linear-gradient(180deg, #c92222, #eab308);
    }

    @keyframes cardSlideUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-radius: 13px;
        padding: 16px 18px;
        animation: cardSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.25s ease,
                    box-shadow 0.25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(234, 179, 8, 0.5);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #b5a39c;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(234, 179, 8, 0.14);
        border: 1px solid rgba(234, 179, 8, 0.32);
        color: #fde047;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-value {
        font-size: 1.48rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 3px;
    }

    .stat-value.gold {
        color: #fde047;
    }

    .stat-sub {
        font-size: 0.79rem;
        color: #9e8c85;
    }

    .insight-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }

    .insight-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.32);
        animation: cardSlideUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .insight-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .insight-link {
        font-size: 0.8rem;
        font-weight: 700;
        color: #fde047;
        padding: 4px 10px;
        border-radius: 7px;
        background: rgba(234, 179, 8, 0.12);
        border: 1px solid rgba(234, 179, 8, 0.3);
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .insight-link:hover {
        background: rgba(234, 179, 8, 0.22);
        color: #ffffff;
    }

    .cat-row {
        margin-bottom: 13px;
    }

    .cat-row:last-child {
        margin-bottom: 0;
    }

    .cat-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.85rem;
        margin-bottom: 6px;
    }

    .cat-name {
        color: #f5ebe6;
        font-weight: 600;
    }

    .cat-count {
        color: #fde047;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .cat-track {
        height: 8px;
        border-radius: 999px;
        background: #2b1818;
        overflow: hidden;
        border: 1px solid #3b2222;
    }

    .cat-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #c92222, #eab308);
        transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .recent-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #2d1919;
    }

    .recent-item:first-child {
        padding-top: 0;
    }

    .recent-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .recent-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .recent-thumb {
        width: 46px;
        height: 36px;
        border-radius: 7px;
        object-fit: cover;
        border: 1px solid #472929;
        flex-shrink: 0;
        display: block;
    }

    .recent-thumb-empty {
        width: 46px;
        height: 36px;
        border-radius: 7px;
        background: #291616;
        border: 1px dashed #523030;
        color: #9e8c85;
        font-size: 0.68rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .recent-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recent-sub {
        font-size: 0.76rem;
        color: #b5a39c;
    }

    .recent-price {
        font-size: 0.86rem;
        font-weight: 800;
        color: #fde047;
        white-space: nowrap;
    }

    .empty-note {
        font-size: 0.85rem;
        color: #9e8c85;
        padding: 8px 0;
    }
</style>

<section class="hero-panel">
    <span class="hero-chip">Dashboard Admin</span>
    <h1>Selamat Datang, {{ auth()->user()->name ?? 'Admin Restoran' }}</h1>
    <p>Ringkasan data hidangan Chinese Food, kategori, tingkat kepedasan, dan estimasi harga restoran Wok &amp; Chopstick.</p>
</section>

<h2 class="section-title">Ringkasan Data Restoran</h2>
<div class="stats-grid">
    <div class="stat-card" style="animation-delay: 40ms;">
        <div class="stat-top">
            <span class="stat-label">Total Menu</span>
            <span class="stat-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </span>
        </div>
        <div class="stat-value">{{ $totalMenus }}</div>
        <div class="stat-sub">Hidangan terdaftar di sistem</div>
    </div>

    <div class="stat-card" style="animation-delay: 90ms;">
        <div class="stat-top">
            <span class="stat-label">Kategori Menu</span>
            <span class="stat-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                </svg>
            </span>
        </div>
        <div class="stat-value">{{ $totalCategories }}</div>
        <div class="stat-sub">Kelompok kategori hidangan</div>
    </div>

    <div class="stat-card" style="animation-delay: 140ms;">
        <div class="stat-top">
            <span class="stat-label">Menu Pedas</span>
            <span class="stat-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 2c2.5 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.5 1.5-4.5 3-6"></path>
                </svg>
            </span>
        </div>
        <div class="stat-value">{{ $spicyMenus }}</div>
        <div class="stat-sub">Varian dengan level pedas</div>
    </div>

    <div class="stat-card" style="animation-delay: 190ms;">
        <div class="stat-top">
            <span class="stat-label">Rata-Rata Harga</span>
            <span class="stat-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v10M9.5 9.5h5a2 2 0 0 1 0 4h-5a2 2 0 0 0 0 4h5"></path>
                </svg>
            </span>
        </div>
        <div class="stat-value gold">Rp {{ number_format($avgPrice, 0, ',', '.') }}</div>
        <div class="stat-sub">Estimasi harga per menu</div>
    </div>
</div>

<div class="insight-grid">
    <div class="insight-card" style="animation-delay: 140ms;">
        <div class="insight-head">
            <h2 class="section-title" style="margin-bottom:0;">Sebaran Kategori</h2>
        </div>

        @forelse ($categoryList as $category)
            @php
                $countInCat = $menus->where('kategori', $category)->count();
                $percentInCat = $totalMenus > 0 ? round(($countInCat / $totalMenus) * 100) : 0;
            @endphp
            <div class="cat-row">
                <div class="cat-meta">
                    <span class="cat-name">{{ $category }}</span>
                    <span class="cat-count">{{ $countInCat }} menu ({{ $percentInCat }}%)</span>
                </div>
                <div class="cat-track">
                    <div class="cat-fill" style="width: {{ $percentInCat }}%;"></div>
                </div>
            </div>
        @empty
            <p class="empty-note">Belum ada data kategori menu.</p>
        @endforelse
    </div>

    <div class="insight-card" style="animation-delay: 200ms;">
        <div class="insight-head">
            <h2 class="section-title" style="margin-bottom:0;">Menu Terbaru</h2>
            <a href="{{ route('menus.index') }}" class="insight-link">Lihat Semua &rarr;</a>
        </div>

        @forelse ($latestMenus as $menu)
            @php
                $imgSrc = null;
                if (!empty($menu->gambar)) {
                    $imgSrc = \Illuminate\Support\Str::startsWith($menu->gambar, ['image/', '/image/', 'http://', 'https://'])
                        ? asset(ltrim($menu->gambar, '/'))
                        : asset('storage/' . ltrim($menu->gambar, '/'));
                }
            @endphp

            <div class="recent-item">
                <div class="recent-left">
                    @if ($imgSrc)
                        <img src="{{ $imgSrc }}" alt="{{ $menu->nama_menu }}" class="recent-thumb">
                    @else
                        <div class="recent-thumb-empty">No Img</div>
                    @endif
                    <div style="min-width:0;">
                        <div class="recent-name">{{ $menu->nama_menu }}</div>
                        <div class="recent-sub">{{ $menu->kategori }} &bull; {{ $menu->level_pedas }}</div>
                    </div>
                </div>
                <div class="recent-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
            </div>
        @empty
            <p class="empty-note">Belum ada hidangan yang ditambahkan.</p>
        @endforelse
    </div>
</div>
@endsection