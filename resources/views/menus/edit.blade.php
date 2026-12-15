@extends('layouts.app')

@section('title', 'Edit Menu — Wok & Chopstick')

@push('styles')
<style>
    .form-card {
        max-width: 680px;
        margin: 0 auto;
        background-color: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
    }

    .form-card h1 {
        font-size: 1.35rem;
        margin-bottom: 18px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 0.94rem;
        background-color: #fff;
        color: var(--ink-main);
    }

    .preview-img {
        width: 140px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 8px;
        display: block;
        border: 1px solid var(--border);
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }
</style>
@endpush

@section('content')
    <div class="form-card">
        <h1>Edit Menu: {{ $menu->nama_menu }}</h1>

        <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_menu">Nama Menu</label>
                <input type="text" id="nama_menu" name="nama_menu" class="form-control" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-control" required>
                    @foreach (['Nasi & Mie', 'Ayam & Bebek', 'Dimsum & Appetizer', 'Sup & Sayuran', 'Minuman & Dessert'] as $cat)
                        <option value="{{ $cat }}" {{ old('kategori', $menu->kategori) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" class="form-control" min="0" value="{{ old('harga', $menu->harga) }}" required>
            </div>

            <div class="form-group">
                <label for="level_pedas">Level Pedas</label>
                <select id="level_pedas" name="level_pedas" class="form-control" required>
                    @foreach (['Tidak Pedas', 'Pedas Ringan', 'Pedas Sedang', 'Ekstra Pedas'] as $level)
                        <option value="{{ $level }}" {{ old('level_pedas', $menu->level_pedas) === $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Menu (kosongkan jika tidak ingin mengganti)</label>
                @if ($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="preview-img">
                @endif
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Perbarui Menu</button>
                <a href="{{ route('menus.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection