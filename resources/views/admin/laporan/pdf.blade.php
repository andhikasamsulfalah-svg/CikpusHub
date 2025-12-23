<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .date {
            text-align: center;
            font-size: 11px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #f1f1f1;
        }
    </style>
</head>
<body>

<h2>LAPORAN PENGADUAN MASYARAKAT</h2>
<div class="date">Tanggal Cetak: {{ $tanggal }}</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Tracking</th>
            <th>Tanggal</th>
            <th>Pelapor</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pengaduan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kode_tracking }}</td>
                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                <td>{{ $item->nama_pelapor }}</td>
                <td>{{ $item->judul_pengaduan }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" align="center">Tidak ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>

