@extends('layouts.admin')

@section('title', 'Tambah Menu — Wok & Chopstick')

@section('content')
@php
    $categoryList = $categories ?? [
        'Nasi & Mie',
        'Ayam & Bebek',
        'Dimsum & Appetizer',
        'Sup & Sayuran',
        'Minuman & Dessert',
    ];
@endphp

<style>
    .form-page-head {
        margin-bottom: 20px;
    }

    .form-page-head h1 {
        font-size: 1.65rem;
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .form-page-head p {
        font-size: 0.88rem;
        color: #b5a39c;
    }

    .form-panel-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-bottom: 3px solid #eab308;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.36);
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }

    .field-group {
        margin-bottom: 18px;
    }

    .form-grid-2 .field-group {
        margin-bottom: 0;
    }

    .field-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #f5ebe6;
        margin-bottom: 7px;
    }

    .field-input,
    .field-select,
    .field-textarea {
        width: 100%;
        padding: 10.5px 13px;
        border-radius: 9px;
        border: 1px solid #442828;
        background: #281616;
        color: #ffffff;
        font-size: 0.9rem;
        font-family: inherit;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .field-input::placeholder,
    .field-textarea::placeholder {
        color: #8c7a73;
    }

    .field-input:focus,
    .field-select:focus,
    .field-textarea:focus {
        outline: none;
        background: #2f1919;
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.16);
    }

    .field-file {
        width: 100%;
        padding: 8.5px 12px;
        border-radius: 9px;
        border: 1px solid #442828;
        background: #281616;
        color: #d6c7c1;
        font-size: 0.86rem;
    }

    .field-file::file-selector-button {
        margin-right: 12px;
        padding: 6px 12px;
        border-radius: 7px;
        border: 1px solid rgba(234, 179, 8, 0.45);
        background: #381e1e;
        color: #fde047;
        font-weight: 700;
        font-size: 0.8rem;
        cursor: pointer;
    }

    .field-textarea {
        min-height: 115px;
        resize: vertical;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
        flex-wrap: wrap;
    }

    .btn-save-menu {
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

    .btn-save-menu:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(166, 28, 28, 0.4);
    }

    .btn-cancel-menu {
        padding: 10px 18px;
        border-radius: 9px;
        border: 1px solid #4d2e2e;
        background: #291616;
        color: #e6d9d3;
        font-size: 0.9rem;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .btn-cancel-menu:hover {
        background: #351d1d;
    }
</style>

<div class="form-page-head">
    <h1>Tambah Menu Restoran</h1>
    <p>Tambahkan hidangan baru ke katalog Wok &amp; Chopstick.</p>
</div>

<div class="form-panel-card">
    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid-2">
            <div class="field-group">
                <label for="nama_menu" class="field-label">Nama Menu</label>
                <input type="text"
                       id="nama_menu"
                       name="nama_menu"
                       class="field-input"
                       value="{{ old('nama_menu') }}"
                       placeholder="Contoh: Nasi Goreng XO Seafood"
                       required>
            </div>

            <div class="field-group">
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" class="field-select" required>
                    @foreach ($categoryList as $cat)
                        <option value="{{ $cat }}" {{ old('kategori') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field-group">
                <label for="harga" class="field-label">Harga (Rp)</label>
                <input type="number"
                       id="harga"
                       name="harga"
                       class="field-input"
                       min="0"
                       value="{{ old('harga') }}"
                       placeholder="Contoh: 35000"
                       required>
            </div>

            <div class="field-group">
                <label for="level_pedas" class="field-label">Level Pedas</label>
                <select id="level_pedas" name="level_pedas" class="field-select" required>
                    @foreach (['Tidak Pedas', 'Pedas Ringan', 'Pedas Sedang', 'Pedas'] as $level)
                        <option value="{{ $level }}" {{ old('level_pedas') === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field-group">
            <label for="gambar" class="field-label">Gambar Menu (JPG, PNG, WEBP — maks. 2MB)</label>
            <input type="file"
                   id="gambar"
                   name="gambar"
                   class="field-file"
                   accept=".jpg,.jpeg,.png,.webp,image/*">
        </div>

        <div class="field-group">
            <label for="deskripsi" class="field-label">Deskripsi</label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      class="field-textarea"
                      placeholder="Tuliskan deskripsi singkat hidangan, bahan utama, dan cita rasanya..."
                      required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save-menu">Simpan</button>
            <a href="{{ route('menus.index') }}" class="btn-cancel-menu">Batal</a>
        </div>
    </form>
</div>
@endsection