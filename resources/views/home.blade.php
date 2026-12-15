@extends('layouts.app')

@section('title', 'Beranda — Wok & Chopstick')

@section('content')
@php
    $homeData = $home ?? [
        'badge'          => 'Selamat Datang di Wok & Chopstick',
        'title'          => 'Cita Rasa Chinese Food Hangat & Autentik',
        'subtitle'       => 'Dari tumisan wok beraroma bawang putih dan cabai pilihan, dimsum kukus hangat, hingga minuman segar—semua disiapkan untuk menemani santap bersama keluarga dan teman.',
        'featured_label' => 'Menu Pilihan',
    ];
@endphp

<style>
    .home-hero {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 92% 18%, rgba(253, 224, 71, 0.16), transparent 42%),
            linear-gradient(135deg, #240707 0%, #631111 55%, #8b1919 100%);
        color: #fff8e7;
        padding: 38px 32px;
        border-radius: 18px;
        margin-bottom: 22px;
        border: 1.5px solid rgba(234, 179, 8, 0.52);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.42);
    }

    .home-hero::before {
        content: "";
        position: absolute;
        inset: 10px;
        border-radius: 12px;
        border: 1px dashed rgba(253, 224, 71, 0.22);
        pointer-events: none;
    }

    .home-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(240px, 0.85fr);
        gap: 24px;
        align-items: center;
    }

    .home-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #ffe58f, #eab308);
        color: #260707;
        padding: 4px 13px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        margin-bottom: 12px;
        box-shadow: 0 4px 12px rgba(234, 179, 8, 0.25);
    }

    .home-title {
        font-size: clamp(1.65rem, 3vw, 2.2rem);
        color: #ffffff;
        margin: 0 0 10px 0;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.01em;
    }

    .home-desc {
        color: #fff3d8;
        max-width: 680px;
        font-size: 0.96rem;
        line-height: 1.65;
        margin: 0 0 22px 0;
    }

    .home-cta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-gold {
        background: linear-gradient(135deg, #ffe082, #eab308);
        color: #260707;
        border-color: rgba(253, 224, 71, 0.65);
        box-shadow: 0 8px 20px rgba(234, 179, 8, 0.28);
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(234, 179, 8, 0.38);
    }

    .hero-highlight-box {
        background: rgba(18, 8, 8, 0.56);
        border: 1px solid rgba(253, 224, 71, 0.3);
        border-radius: 14px;
        padding: 18px 20px;
        backdrop-filter: blur(6px);
    }

    .hero-highlight-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: #fde047;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .hero-highlight-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 0.86rem;
        color: #faf0e6;
    }

    .hero-highlight-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.12);
    }

    .hero-highlight-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .hero-highlight-list strong {
        color: #fde047;
        font-size: 0.82rem;
    }

    /* Strip Keunggulan */
    .perks-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }

    .perk-item {
        background: #1c0f0f;
        border: 1px solid #382020;
        border-radius: 12px;
        padding: 13px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: border-color 0.22s ease, transform 0.22s var(--ease-smooth);
    }

    .perk-item:hover {
        border-color: rgba(234, 179, 8, 0.45);
        transform: translateY(-2px);
    }

    .perk-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fde047, #c92222);
        box-shadow: 0 0 10px rgba(234, 179, 8, 0.5);
        flex-shrink: 0;
    }

    .perk-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }

    .perk-sub {
        font-size: 0.77rem;
        color: #b5a39c;
        line-height: 1.35;
    }

    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .section-head h2 {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 1.35rem;
        color: #ffffff;
        margin: 0;
        font-weight: 800;
    }

    .section-head h2::before {
        content: "";
        width: 4px;
        height: 20px;
        border-radius: 999px;
        background: linear-gradient(180deg, #c92222, #eab308);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
        gap: 22px;
    }

    @keyframes homeCardEnter {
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
        background: linear-gradient(180deg, #221212 0%, #1b0e0e 100%);
        border: 1px solid #3a2121;
        border-bottom: 3px solid #eab308;
        border-radius: 15px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.38);
        animation: homeCardEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.28s ease;
    }

    .menu-card:hover {
        transform: translateY(-6px);
        border-color: rgba(234, 179, 8, 0.6);
        border-bottom-color: #c92222;
        box-shadow: 0 20px 38px rgba(0, 0, 0, 0.52);
    }

    .media-frame {
        position: relative;
        overflow: hidden;
        height: 192px;
        background: #281616;
    }

    .media-frame::after {
        content: "";
        position: absolute;
        inset: auto 0 0 0;
        height: 56px;
        background: linear-gradient(to top, rgba(27, 14, 14, 0.85), transparent);
        pointer-events: none;
    }

    .menu-rank {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        background: rgba(18, 9, 9, 0.82);
        color: #fde047;
        border: 1px solid rgba(253, 224, 71, 0.45);
        font-size: 0.72rem;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
        backdrop-filter: blur(4px);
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
        font-size: 0.74rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(200, 35, 35, 0.24);
        color: #fca5a5;
        border: 1px solid rgba(248, 113, 113, 0.35);
    }

    .badge-spicy {
        font-size: 0.74rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(234, 179, 8, 0.16);
        color: #fde047;
        border: 1px solid rgba(234, 179, 8, 0.35);
    }

    .menu-title {
        font-size: 1.08rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px 0;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }

    .menu-card:hover .menu-title {
        color: #fde047;
    }

    .menu-desc {
        font-size: 0.87rem;
        color: #cfc1bb;
        margin: 0;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .menu-footer {
        padding: 12px 18px;
        border-top: 1px solid #2e1a1a;
        background: #160b0b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .menu-price-label {
        font-size: 0.72rem;
        color: #9e8c85;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 700;
    }

    .menu-price {
        font-size: 1.05rem;
        font-weight: 800;
        color: #fde047;
    }

    @media (max-width: 860px) {
        .home-hero-grid {
            grid-template-columns: 1fr;
        }

        .perks-strip {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="home-hero">
    <div class="home-hero-grid">
        <div>
            <span class="home-badge">{{ $homeData['badge'] }}</span>
            <h1 class="home-title">{{ $homeData['title'] }}</h1>
            <p class="home-desc">{{ $homeData['subtitle'] }}</p>
            <div class="home-cta">
                <a href="{{ route('landing') }}" class="btn btn-gold">Lihat Semua Menu</a>
                <a href="{{ route('profile') }}" class="btn btn-outline">Profil Wok & Chopstick</a>
            </div>
        </div>

        <div class="hero-highlight-box">
            <div class="hero-highlight-label">Ciri Khas Dapur</div>
            <ul class="hero-highlight-list">
                <li>
                    <span>Teknik Masak</span>
                    <strong>Wok Hei &amp; Kukus</strong>
                </li>
                <li>
                    <span>Bahan Baku</span>
                    <strong>Segar Setiap Hari</strong>
                </li>
                <li>
                    <span>Varian Rasa</span>
                    <strong>Gurih, Manis &amp; Mala</strong>
                </li>
            </ul>
        </div>
    </div>
</section>

<div class="perks-strip">
    <div class="perk-item">
        <span class="perk-dot"></span>
        <div>
            <div class="perk-title">Racikan Bumbu Autentik</div>
            <div class="perk-sub">Aroma bawang putih, jahe, dan saus pilihan yang pas</div>
        </div>
    </div>

    <div class="perk-item">
        <span class="perk-dot"></span>
        <div>
            <div class="perk-title">Disajikan Hangat</div>
            <div class="perk-sub">Dimasak segar untuk santap keluarga maupun acara</div>
        </div>
    </div>

    <div class="perk-item">
        <span class="perk-dot"></span>
        <div>
            <div class="perk-title">Level Pedas Terukur</div>
            <div class="perk-sub">Mulai dari tidak pedas hingga ekstra pedas mala</div>
        </div>
    </div>
</div>

<div class="section-head">
    <h2>{{ $homeData['featured_label'] }}</h2>
    <a href="{{ route('landing') }}" class="btn btn-outline btn-sm">Selengkapnya &rarr;</a>
</div>

<div class="menu-grid">
    @foreach ($featuredMenus as $menu)
        @php
            $imgSrc = null;
            if (!empty($menu->gambar)) {
                $imgSrc = \Illuminate\Support\Str::startsWith($menu->gambar, ['image/', '/image/', 'http://', 'https://'])
                    ? asset(ltrim($menu->gambar, '/'))
                    : asset('storage/' . ltrim($menu->gambar, '/'));
            }
        @endphp

        <article class="menu-card" style="animation-delay: {{ min($loop->index * 60, 360) }}ms;">
            <div>
                <div class="media-frame">
                    <span class="menu-rank">#{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
                    <h3 class="menu-title">{{ $menu->nama_menu }}</h3>
                    <p class="menu-desc">{{ $menu->deskripsi }}</p>
                </div>
            </div>

            <div class="menu-footer">
                <span class="menu-price-label">Harga</span>
                <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
            </div>
        </article>
    @endforeach
</div>
@endsection