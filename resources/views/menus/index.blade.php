@extends('layouts.admin')

@section('title', 'Data Menu — Wok & Chopstick')

@section('content')
<style>
    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.2rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0;
    }

    .section-title::before {
        content: "";
        width: 4px;
        height: 20px;
        border-radius: 999px;
        background: linear-gradient(180deg, #c92222, #eab308);
    }

    .btn-add-menu {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: 9px;
        background: linear-gradient(135deg, #c92222, #8c1616);
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 700;
        border: 1px solid rgba(253, 224, 71, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-add-menu:hover {
        transform: translateY(-1px);
        filter: brightness(1.06);
        box-shadow: 0 6px 16px rgba(166, 28, 28, 0.38);
    }

    .table-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .table-card {
        background: #1f1111;
        border: 1px solid #3a2121;
        border-radius: 14px;
        padding: 16px;
        overflow-x: auto;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.32);
    }

    table.menu-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
        color: #f5ebe6;
    }

    table.menu-table thead th {
        text-align: left;
        padding: 12px;
        background: #291616;
        color: #fde047;
        font-size: 0.77rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 1.5px solid #4a2929;
    }

    table.menu-table tbody tr {
        border-bottom: 1px solid #2e1a1a;
        transition: background-color 0.2s ease;
    }

    table.menu-table tbody tr:hover {
        background-color: #281616;
    }

    table.menu-table tbody td {
        padding: 12px;
        vertical-align: middle;
    }

    .thumb-mini {
        width: 54px;
        height: 42px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #4a2929;
        display: block;
    }

    .thumb-empty {
        width: 54px;
        height: 42px;
        border-radius: 7px;
        background: #2b1818;
        border: 1px dashed #523030;
        color: #9e8c85;
        font-size: 0.72rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cat-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        background: rgba(200, 35, 35, 0.22);
        color: #fca5a5;
        border: 1px solid rgba(248, 113, 113, 0.35);
    }

    .spicy-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        background: rgba(234, 179, 8, 0.16);
        color: #fde047;
        border: 1px solid rgba(234, 179, 8, 0.35);
    }

    .price-text {
        font-weight: 700;
        color: #fde047;
        white-space: nowrap;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .act-btn {
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        transition: transform 0.16s ease, background-color 0.2s ease;
    }

    .act-btn:hover {
        transform: translateY(-1px);
    }

    .act-detail {
        background: #2b1d1d;
        color: #f5ebe6;
        border-color: #4c3333;
    }

    .act-edit {
        background: rgba(234, 179, 8, 0.18);
        color: #fde047;
        border-color: rgba(234, 179, 8, 0.4);
    }

    .act-delete {
        background: rgba(220, 38, 38, 0.2);
        color: #fca5a5;
        border-color: rgba(248, 113, 113, 0.4);
    }
</style>

<div class="table-header-row" id="daftar-menu-tabel">
    <h1 class="section-title">Daftar Menu Restoran</h1>
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('menus.export.pdf') }}" target="_blank" class="btn-add-menu" style="background:#291616; color:#fde047; border-color:rgba(234,179,8,0.45);">
            Export PDF
        </a>
        <a href="{{ route('menus.create') }}" class="btn-add-menu">+ Tambah Menu</a>
    </div>
</div>

<div class="table-card">
    <table class="menu-table" id="menusTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Level Pedas</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($menus as $menu)
                @php
                    $imgSrc = null;
                    if (!empty($menu->gambar)) {
                        $imgSrc = \Illuminate\Support\Str::startsWith($menu->gambar, ['image/', '/image/', 'http://', 'https://'])
                            ? asset(ltrim($menu->gambar, '/'))
                            : asset('storage/' . ltrim($menu->gambar, '/'));
                    }
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $menu->nama_menu }}" class="thumb-mini">
                        @else
                            <div class="thumb-empty">No Img</div>
                        @endif
                    </td>
                    <td><strong>{{ $menu->nama_menu }}</strong></td>
                    <td><span class="cat-pill">{{ $menu->kategori }}</span></td>
                    <td><span class="spicy-pill">{{ $menu->level_pedas }}</span></td>
                    <td><span class="price-text">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span></td>
                    <td>{{ \Illuminate\Support\Str::limit($menu->deskripsi, 65) }}</td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('menus.show', $menu) }}" class="act-btn act-detail">Detail</a>
                            <a href="{{ route('menus.edit', $menu) }}" class="act-btn act-edit">Edit</a>
                            <form action="{{ route('menus.destroy', $menu) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="act-btn act-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
            window.jQuery('#menusTable').DataTable({
                pageLength: 10,
                language: {
                    search: 'Cari menu:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ menu',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    },
                    zeroRecords: 'Tidak ada data menu yang cocok.'
                }
            });
        }
    });
</script>
@endpush