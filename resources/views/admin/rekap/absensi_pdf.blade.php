<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h3 { margin: 0; }
        .muted { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; }
        th { background: #eee; text-align: center; }
        td { text-align: center; }
        td.name { text-align: left; }
    </style>
</head>
<body>
    <h3>Rekap Absensi</h3>
    <div class="muted">
        Semester Aktif: {{ $semesterAktif->nama }} ({{ $semesterAktif->tahunAjaran->nama }})
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>H</th>
                <th>A</th>
                <th>I</th>
                <th>S</th>
                <th>T</th>
                <th>P</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td class="name">{{ $row->nama }}</td>
                <td>{{ $row->nama_kelas }}</td>
                <td>{{ $row->hadir }}</td>
                <td>{{ $row->alfa }}</td>
                <td>{{ $row->izin }}</td>
                <td>{{ $row->sakit }}</td>
                <td>{{ $row->terlambat }}</td>
                <td>{{ $row->pulang_cepat }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
