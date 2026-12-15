@extends('layouts.admin')

@section('title', 'Kelola Konten Beranda — Wok & Chopstick')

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
        min-height: 100px;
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
    <h1>Kelola Konten Beranda</h1>
    <p>Atur teks sambutan utama dan jumlah menu unggulan yang tampil di halaman Beranda.</p>
</div>

<div class="edit-card">
    <form action="{{ route('admin.home.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid-2">
            <div class="f-group">
                <label for="badge" class="f-label">Badge Sambutan</label>
                <input type="text" id="badge" name="badge" class="f-input"
                       value="{{ old('badge', $home['badge']) }}" required>
            </div>

            <div class="f-group">
                <label for="title" class="f-label">Judul Utama Beranda</label>
                <input type="text" id="title" name="title" class="f-input"
                       value="{{ old('title', $home['title']) }}" required>
            </div>
        </div>

        <div class="f-group">
            <label for="subtitle" class="f-label">Deskripsi Hero Beranda</label>
            <textarea id="subtitle" name="subtitle" class="f-textarea" required>{{ old('subtitle', $home['subtitle']) }}</textarea>
        </div>

        <div class="grid-2">
            <div class="f-group">
                <label for="featured_label" class="f-label">Judul Bagian Menu Unggulan</label>
                <input type="text" id="featured_label" name="featured_label" class="f-input"
                       value="{{ old('featured_label', $home['featured_label']) }}" required>
            </div>

            <div class="f-group">
                <label for="featured_count" class="f-label">Jumlah Menu Ditampilkan (1–15)</label>
                <input type="number" id="featured_count" name="featured_count" class="f-input"
                       min="1" max="15" value="{{ old('featured_count', $home['featured_count']) }}" required>
            </div>
        </div>

        <div class="f-actions">
            <button type="submit" class="btn-gold-save">Simpan Konten Beranda</button>
        </div>
    </form>
</div>
@endsection