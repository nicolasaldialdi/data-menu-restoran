@extends('layouts.app')

@section('title', 'Katalog Menu — Wok & Chopstick')

@section('content')
@php
    $activeCategory = request('kategori');
@endphp

<style>
    .catalog-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #270909 0%, #651212 58%, #8c1a1a 100%);
        color: #fff8e7;
        padding: 36px 28px;
        border-radius: 16px;
        margin-bottom: 24px;
        border: 1.5px solid rgba(234, 179, 8, 0.5);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .catalog-hero::after {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(253, 224, 71, 0.16), transparent 70%);
        pointer-events: none;
    }

    .catalog-badge {
        display: inline-block;
        background: #ffd966;
        color: #2b0909;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.25px;
        margin-bottom: 10px;
    }

    .catalog-title {
        font-size: 1.85rem;
        color: #ffffff;
        margin: 0 0 8px 0;
        font-weight: 700;
        line-height: 1.25;
    }

    .catalog-desc {
        color: #fff2d6;
        max-width: 680px;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
    }

    .filter-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .filter-chip {
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        background: #1f1111;
        color: #e6d9d3;
        border: 1px solid #3a2121;
        transition: transform 0.2s var(--ease-smooth),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    color 0.2s ease;
    }

    .filter-chip:hover {
        background: #281616;
        border-color: rgba(234, 179, 8, 0.5);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .filter-chip.is-active {
        background: linear-gradient(135deg, #c92222, #8c1616);
        color: #ffffff;
        border-color: rgba(253, 224, 71, 0.45);
        box-shadow: 0 6px 16px rgba(143, 22, 22, 0.35);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
        gap: 22px;
    }

    @keyframes landingCardEnter {
        from {
            opacity: 0;
            transform: translateY(16px) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .menu-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-bottom: 3px solid #eab308;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.34);
        animation: landingCardEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.28s ease;
    }

    .menu-card:hover {
        transform: translateY(-6px);
        border-color: rgba(234, 179, 8, 0.55);
        border-bottom-color: #c92222;
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.48);
    }

    .media-frame {
        position: relative;
        overflow: hidden;
        height: 185px;
        background: #281616;
    }

    .menu-thumb {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .menu-card:hover .menu-thumb {
        transform: scale(1.06);
    }

    .menu-placeholder {
        width: 100%;
        height: 100%;
        background: repeating-linear-gradient(
            -45deg,
            #281616,
            #281616 12px,
            #311b1b 12px,
            #311b1b 24px
        );
        color: #b5a39c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.86rem;
        font-weight: 700;
    }

    .menu-body {
        padding: 17px 18px 14px;
        flex: 1;
    }

    .meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .badge-cat {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(200, 35, 35, 0.22);
        color: #fca5a5;
        border: 1px solid rgba(248, 113, 113, 0.35);
    }

    .badge-spicy {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(234, 179, 8, 0.16);
        color: #fde047;
        border: 1px solid rgba(234, 179, 8, 0.35);
    }

    .menu-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px 0;
        transition: color 0.2s ease;
    }

    .menu-card:hover .menu-title {
        color: #fde047;
    }

    .menu-desc {
        font-size: 0.88rem;
        color: #cfc1bb;
        margin: 0;
        line-height: 1.55;
    }

    .menu-footer {
        padding: 12px 18px;
        border-top: 1px solid #2e1a1a;
        background: #190d0d;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .menu-price {
        font-size: 1.04rem;
        font-weight: 800;
        color: #fde047;
    }

    .empty-catalog {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-radius: 14px;
        padding: 36px 24px;
        text-align: center;
        color: #cfc1bb;
    }
</style>

<section class="catalog-hero">
    <span class="catalog-badge">Autentik Wok &amp; Dimsum</span>
    <h1 class="catalog-title">Menu Spesial Wok &amp; Chopstick</h1>
    <p class="catalog-desc">Nikmati hidangan pilihan mulai dari nasi &amp; mie goreng, ayam &amp; bebek panggang, dimsum kukus hangat, hingga hidangan penutup segar.</p>
</section>

<div class="filter-bar">
    <a href="{{ route('landing') }}" class="filter-chip {{ empty($activeCategory) ? 'is-active' : '' }}">
        Semua Menu
    </a>
    @foreach ($categories as $category)
        <a href="{{ route('landing', ['kategori' => $category]) }}"
           class="filter-chip {{ $activeCategory === $category ? 'is-active' : '' }}">
            {{ $category }}
        </a>
    @endforeach
</div>

@if ($menus->isEmpty())
    <div class="empty-catalog">
        <p>Belum ada menu yang tersedia untuk kategori ini.</p>
    </div>
@else
    <div class="menu-grid">
        @foreach ($menus as $menu)
            @php
                $imgSrc = null;
                if (!empty($menu->gambar)) {
                    $imgSrc = \Illuminate\Support\Str::startsWith($menu->gambar, ['image/', '/image/', 'http://', 'https://'])
                        ? asset(ltrim($menu->gambar, '/'))
                        : asset('storage/' . ltrim($menu->gambar, '/'));
                }
            @endphp

            <article class="menu-card" style="animation-delay: {{ min($loop->index * 55, 360) }}ms;">
                <div>
                    <div class="media-frame">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $menu->nama_menu }}" class="menu-thumb">
                        @else
                            <div class="menu-placeholder">Foto Menu Belum Tersedia</div>
                        @endif
                    </div>

                    <div class="menu-body">
                        <div class="meta-row">
                            <span class="badge-cat">{{ $menu->kategori }}</span>
                            <span class="badge-spicy">{{ $menu->level_pedas }}</span>
                        </div>
                        <h2 class="menu-title">{{ $menu->nama_menu }}</h2>
                        <p class="menu-desc">{{ $menu->deskripsi }}</p>
                    </div>
                </div>

                <div class="menu-footer">
                    <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection