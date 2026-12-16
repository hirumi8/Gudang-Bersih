<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Alat Kebersihan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #20352d; font-size: 10px; }
        h1 { margin: 0 0 6px; color: #176b52; font-size: 20px; }
        p { margin: 0 0 18px; color: #61736b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #176b52; color: #fff; text-align: left; }
        th, td { border: 1px solid #dfe7df; padding: 8px; }
        tr:nth-child(even) { background: #f3f7f3; }
        .empty { text-align: center; color: #61736b; }
    </style>
</head>
<body>
    <h1>Laporan Inventaris Alat Kebersihan Kantor</h1>
    <p>Dicetak {{ now()->format('d-m-Y H:i') }} · Total {{ $alat->count() }} alat</p>
    <table>
        <thead><tr><th>ID Alat</th><th>Nama Alat</th><th>Jenis</th><th>Kondisi</th><th>Lokasi Penyimpanan</th><th>Gambar</th></tr></thead>
        <tbody>
            @forelse ($alat as $item)
                <tr>
                    <td>{{ $item->id_alat }}</td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->lokasi_penyimpanan }}</td>
                    <td>{{ basename($item->gambar) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada data alat kebersihan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
