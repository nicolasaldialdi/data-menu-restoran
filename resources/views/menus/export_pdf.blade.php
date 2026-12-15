<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu — {{ $profile['brand_name'] ?? 'Wok & Chopstick' }}</title>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #120909;
            color: #faf5f0;
            padding: 24px;
            line-height: 1.5;
        }

        .toolbar {
            max-width: 980px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-print {
            background: linear-gradient(135deg, #c92222, #8c1616);
            color: #ffffff;
            border-color: rgba(253, 224, 71, 0.35);
        }

        .btn-back {
            background: #241313;
            color: #fde047;
            border-color: #482929;
        }

        .sheet {
            max-width: 980px;
            margin: 0 auto;
            background: #ffffff;
            color: #1e1815;
            border-radius: 12px;
            padding: 28px 30px;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.45);
        }

        .sheet-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 2px solid #8c1616;
        }

        .sheet-brand {
            font-size: 1.45rem;
            font-weight: 800;
            color: #741010;
            margin-bottom: 4px;
        }

        .sheet-sub {
            font-size: 0.86rem;
            color: #5c4d45;
        }

        .sheet-meta {
            text-align: right;
            font-size: 0.82rem;
            color: #5c4d45;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }

        thead th {
            background: #741010;
            color: #fde047;
            text-align: left;
            padding: 10px 12px;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #e7ddd0;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background: #faf6f0;
        }

        .price {
            font-weight: 700;
            color: #741010;
            white-space: nowrap;
        }

        .sheet-footer {
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #e7ddd0;
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #6b5b52;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
            }

            thead th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div style="font-size:0.86rem; color:#cfc1bb;">
            Gunakan dialog cetak lalu pilih <strong>Save as PDF</strong> untuk menyimpan file.
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('menus.index') }}" class="btn btn-back">&larr; Kembali ke Data Menu</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="sheet">
        <div class="sheet-header">
            <div>
                <div class="sheet-brand">{{ $profile['brand_name'] ?? 'Wok & Chopstick' }}</div>
                <div class="sheet-sub">Rekap Daftar Menu Restoran &mdash; {{ $profile['specialty'] ?? 'Chinese Food & Dimsum' }}</div>
            </div>
            <div class="sheet-meta">
                <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d M Y, H:i') }}</div>
                <div><strong>Total Menu:</strong> {{ $menus->count() }} hidangan</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:46px;">No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Level Pedas</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $menu->nama_menu }}</strong></td>
                        <td>{{ $menu->kategori }}</td>
                        <td>{{ $menu->level_pedas }}</td>
                        <td class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>{{ $menu->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px; color:#6b5b52;">
                            Belum ada data menu restoran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="sheet-footer">
            <span>{{ $profile['location'] ?? 'Wok & Chopstick' }}</span>
            <span>Sistem Manajemen Menu Restoran</span>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 250);
        });
    </script>
</body>
</html>