<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Sikap & BK</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h3 align="center">
    Rekap Sikap & BK<br>
    Semester {{ ucfirst($semesterAktif->nama) }}
    ({{ $semesterAktif->tahunAjaran->nama }})
</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Sikap Terakhir</th>
            <th>Total Poin BK</th>
            <th>Jumlah Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->kelas->nama_kelas }}</td>
            <td>{{ optional($row->sikap->last())->kategori ?? '-' }}</td>
            <td>{{ $row->catatanBk->sum('poin') }}</td>
            <td>{{ $row->catatanBk->count() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
