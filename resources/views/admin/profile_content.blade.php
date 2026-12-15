@extends('layouts.admin')

@section('title', 'Kelola Profil Restoran — Wok & Chopstick')

@section('content')
<style>
    .edit-head {
        margin-bottom: 20px;
    }

    .edit-head h1 {
        font-size: 1.65rem;
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .edit-head p {
        font-size: 0.88rem;
        color: #b5a39c;
    }

    .edit-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-bottom: 3px solid #eab308;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.36);
    }

    .grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }

    .f-group {
        margin-bottom: 18px;
    }

    .grid-2 .f-group {
        margin-bottom: 0;
    }

    .f-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #f5ebe6;
        margin-bottom: 7px;
    }

    .f-input,
    .f-textarea {
        width: 100%;
        padding: 10.5px 13px;
        border-radius: 9px;
        border: 1px solid #442828;
        background: #281616;
        color: #ffffff;
        font-size: 0.9rem;
        font-family: inherit;
    }

    .f-input:focus,
    .f-textarea:focus {
        outline: none;
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.16);
    }

    .f-textarea {
        min-height: 95px;
        resize: vertical;
    }

    .f-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-gold-save {
        padding: 10px 20px;
        border-radius: 9px;
        border: 1px solid rgba(253, 224, 71, 0.35);
        background: linear-gradient(135deg, #c92222, #8c1616);
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-gold-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(166, 28, 28, 0.4);
    }
</style>

<div class="edit-head">
    <h1>Kelola Informasi Profil Restoran</h1>
    <p>Perbarui cerita restoran, jam operasional, lokasi, dan kontak untuk halaman profil publik Wok &amp; Chopstick.</p>
</div>

<div class="edit-card">
    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid-2">
            <div class="f-group">
                <label for="badge" class="f-label">Badge Header Profil</label>
                <input type="text" id="badge" name="badge" class="f-input"
                       value="{{ old('badge', $profile['badge']) }}" required>
            </div>

            <div class="f-group">
                <label for="title" class="f-label">Judul Halaman Profil</label>
                <input type="text" id="title" name="title" class="f-input"
                       value="{{ old('title', $profile['title']) }}" required>
            </div>
        </div>

        <div class="f-group">
            <label for="subtitle" class="f-label">Subjudul Profil</label>
            <input type="text" id="subtitle" name="subtitle" class="f-input"
                   value="{{ old('subtitle', $profile['subtitle']) }}" required>
        </div>

        <div class="f-group">
            <label for="about_1" class="f-label">Tentang Kami (Paragraf 1)</label>
            <textarea id="about_1" name="about_1" class="f-textarea" required>{{ old('about_1', $profile['about_1']) }}</textarea>
        </div>

        <div class="f-group">
            <label for="about_2" class="f-label">Tentang Kami (Paragraf 2)</label>
            <textarea id="about_2" name="about_2" class="f-textarea" required>{{ old('about_2', $profile['about_2']) }}</textarea>
        </div>

        <div class="grid-2">
            <div class="f-group">
                <label for="brand_name" class="f-label">Nama Brand</label>
                <input type="text" id="brand_name" name="brand_name" class="f-input"
                       value="{{ old('brand_name', $profile['brand_name']) }}" required>
            </div>

            <div class="f-group">
                <label for="specialty" class="f-label">Spesialisasi</label>
                <input type="text" id="specialty" name="specialty" class="f-input"
                       value="{{ old('specialty', $profile['specialty']) }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="f-group">
                <label for="hours" class="f-label">Jam Operasional</label>
                <input type="text" id="hours" name="hours" class="f-input"
                       value="{{ old('hours', $profile['hours']) }}" required>
            </div>

            <div class="f-group">
                <label for="contact" class="f-label">Kontak</label>
                <input type="text" id="contact" name="contact" class="f-input"
                       value="{{ old('contact', $profile['contact']) }}" required>
            </div>
        </div>

        <div class="f-group">
            <label for="location" class="f-label">Lokasi Restoran</label>
            <input type="text" id="location" name="location" class="f-input"
                   value="{{ old('location', $profile['location']) }}" required>
        </div>

        <div class="f-actions">
            <button type="submit" class="btn-gold-save">Simpan Profil Restoran</button>
        </div>
    </form>
</div>
@endsection