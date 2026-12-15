@extends('layouts.app')

@section('title', 'Profil Restoran — Wok & Chopstick')

@section('content')
@php
    $profileData = $profile ?? [
        'badge'      => 'Cerita & Identitas Dapur',
        'title'      => 'Profil Wok & Chopstick',
        'subtitle'   => 'Mengenal lebih dekat konsep dapur, racikan bumbu, serta layanan hidangan Chinese Food kami.',
        'about_1'    => 'Wok & Chopstick menghadirkan perpaduan hidangan klasik Chinese Food dengan bahan segar harian—mulai dari nasi & mie goreng, olahan ayam dan bebek, dimsum kukus, hingga sup hangat dan minuman penutup.',
        'about_2'    => 'Setiap menu ditandai dengan tingkat kepedasan yang jelas agar tamu mudah menyesuaikan pilihan sesuai selera, baik untuk santap siang cepat maupun makan malam bersama.',
        'brand_name' => 'Wok & Chopstick',
        'specialty'  => 'Chinese Food & Dimsum',
        'hours'      => 'Setiap Hari, 10.00 – 22.00 WIB',
        'location'   => 'Jl. Melati Raya No. 88, Jakarta',
        'contact'    => '(021) 555-0188',
    ];
@endphp

<style>
    .profile-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #270909 0%, #651212 58%, #8c1a1a 100%);
        color: #fff8e7;
        padding: 38px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        border: 1.5px solid rgba(234, 179, 8, 0.5);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .profile-header::after {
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

    .profile-badge {
        display: inline-block;
        background: #ffd966;
        color: #2b0909;
        padding: 4px 13px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.25px;
        margin-bottom: 12px;
    }

    .profile-header h1 {
        font-size: 1.9rem;
        color: #ffffff;
        margin: 0 0 8px 0;
        font-weight: 700;
        line-height: 1.25;
    }

    .profile-header p {
        color: #fff2d6;
        margin: 0;
        max-width: 700px;
        font-size: 0.96rem;
        line-height: 1.65;
    }

    @keyframes profileCardEnter {
        from {
            opacity: 0;
            transform: translateY(16px) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .profile-main-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 22px;
        margin-bottom: 28px;
    }

    .profile-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-bottom: 3px solid #eab308;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.34);
        animation: profileCardEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.28s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        border-color: rgba(234, 179, 8, 0.55);
        border-bottom-color: #c92222;
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.46);
    }

    .profile-card h2 {
        font-size: 1.18rem;
        color: #fde047;
        margin: 0 0 12px 0;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .profile-card h2::before {
        content: "";
        width: 4px;
        height: 18px;
        border-radius: 999px;
        background: linear-gradient(180deg, #c92222, #eab308);
        display: inline-block;
    }

    .profile-card p {
        color: #cfc1bb;
        font-size: 0.92rem;
        margin: 0 0 12px 0;
        line-height: 1.65;
    }

    .profile-card p:last-child {
        margin-bottom: 0;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 0.91rem;
        color: #e6d9d3;
    }

    .info-list li {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px dashed #3a2121;
        transition: padding-left 0.2s ease, color 0.2s ease;
    }

    .info-list li:hover {
        padding-left: 4px;
        color: #fde047;
    }

    .info-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: #b5a39c;
        font-weight: 600;
        flex-shrink: 0;
    }

    .info-value {
        text-align: right;
        font-weight: 600;
        color: #ffffff;
    }

    .pillars-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.25rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 16px 0;
    }

    .pillars-title::before {
        content: "";
        width: 4px;
        height: 18px;
        border-radius: 999px;
        background: linear-gradient(180deg, #c92222, #eab308);
    }

    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
        gap: 18px;
        margin-bottom: 26px;
    }

    .pillar-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-top: 3px solid #c92222;
        border-radius: 13px;
        padding: 18px 20px;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.3);
        animation: profileCardEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                    border-top-color 0.25s ease;
    }

    .pillar-card:hover {
        transform: translateY(-5px);
        border-top-color: #eab308;
        box-shadow: 0 16px 30px rgba(0, 0, 0, 0.42);
    }

    .pillar-tag {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
        background: rgba(234, 179, 8, 0.16);
        color: #fde047;
        border: 1px solid rgba(234, 179, 8, 0.35);
        margin-bottom: 10px;
    }

    .pillar-card h3 {
        font-size: 1.02rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px 0;
    }

    .pillar-card p {
        font-size: 0.87rem;
        color: #cfc1bb;
        margin: 0;
        line-height: 1.55;
    }

    .profile-cta-bar {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-radius: 14px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.3);
    }

    .profile-cta-bar p {
        margin: 0;
        font-size: 0.92rem;
        color: #e6d9d3;
    }
</style>

<section class="profile-header">
    <span class="profile-badge">{{ $profileData['badge'] }}</span>
    <h1>{{ $profileData['title'] }}</h1>
    <p>{{ $profileData['subtitle'] }}</p>
</section>

<div class="profile-main-grid">
    <div class="profile-card" style="animation-delay: 60ms;">
        <h2>Tentang Kami</h2>
        <p>{{ $profileData['about_1'] }}</p>
        <p>{{ $profileData['about_2'] }}</p>
    </div>

    <div class="profile-card" style="animation-delay: 130ms;">
        <h2>Informasi Restoran</h2>
        <ul class="info-list">
            <li>
                <span class="info-label">Nama Brand</span>
                <span class="info-value">{{ $profileData['brand_name'] }}</span>
            </li>
            <li>
                <span class="info-label">Spesialisasi</span>
                <span class="info-value">{{ $profileData['specialty'] }}</span>
            </li>
            <li>
                <span class="info-label">Jam Operasional</span>
                <span class="info-value">{{ $profileData['hours'] }}</span>
            </li>
            <li>
                <span class="info-label">Lokasi</span>
                <span class="info-value">{{ $profileData['location'] }}</span>
            </li>
            <li>
                <span class="info-label">Kontak</span>
                <span class="info-value">{{ $profileData['contact'] }}</span>
            </li>
        </ul>
    </div>
</div>

<h2 class="pillars-title">Keunggulan Dapur Kami</h2>
<div class="pillars-grid">
    <article class="pillar-card" style="animation-delay: 160ms;">
        <span class="pillar-tag">Wok Hei</span>
        <h3>Tumisan Api Besar</h3>
        <p>Dimasak cepat di atas wajan panas untuk menjaga tekstur renyah sayur dan aroma gurih khas masakan wok.</p>
    </article>

    <article class="pillar-card" style="animation-delay: 220ms;">
        <span class="pillar-tag">Fresh Ingredients</span>
        <h3>Bahan Segar Harian</h3>
        <p>Memilih bahan baku pilihan setiap hari demi rasa yang konsisten dan kualitas hidangan yang terjaga.</p>
    </article>

    <article class="pillar-card" style="animation-delay: 280ms;">
        <span class="pillar-tag">Steamed Fresh</span>
        <h3>Dimsum Kukus Hangat</h3>
        <p>Disajikan hangat dengan isian padat berpadu saus cocolan gurih dan chili oil pilihan.</p>
    </article>

    <article class="pillar-card" style="animation-delay: 340ms;">
        <span class="pillar-tag">Spice Guide</span>
        <h3>Level Pedas Terukur</h3>
        <p>Label tingkat pedas yang jelas membantu tamu memilih hidangan yang paling pas di lidah.</p>
    </article>
</div>

<div class="profile-cta-bar">
    <p>Ingin langsung melihat daftar lengkap hidangan dan harga per kategori?</p>
    <a href="{{ route('landing') }}" class="btn btn-primary">Jelajahi Katalog Menu</a>
</div>
@endsection