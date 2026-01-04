{{-- Nama : Raihana_202312068--}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan Warga</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px; font-size: 13px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Laporan Pengaduan Warga</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Balasan Admin</th>
            <th>Waktu</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pengaduan as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $p->judul }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->balasan_admin ?? '-' }}</td>
            <td>{{ $p->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan Warga</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px; font-size: 13px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Laporan Pengaduan Warga</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Balasan Admin</th>
            <th>Waktu</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pengaduan as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $p->judul }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->balasan_admin ?? '-' }}</td>
            <td>{{ $p->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
