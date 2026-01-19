@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Rekap Absensi</h4>
        <small class="text-muted">
            Semester Aktif: {{ $semesterAktif->nama }}
            ({{ $semesterAktif->tahunAjaran->nama }})
        </small>\
        <div class="d-flex gap-2">
            <a href="{{ route('admin.rekap.absensi.excel') }}"
            class="btn btn-success btn-sm">
                Export Excel
            </a>
            <a href="{{ route('admin.rekap.absensi.pdf') }}" class="btn btn-danger btn-sm">
                Export PDF
            </a>
        </div>
    </div>
   
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light text-center">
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
            @forelse ($data as $row)
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-start">{{ $row->nama }}</td>
                    <td>{{ $row->nama_kelas }}</td>
                    <td>{{ $row->hadir }}</td>
                    <td>{{ $row->alfa }}</td>
                    <td>{{ $row->izin }}</td>
                    <td>{{ $row->sakit }}</td>
                    <td>{{ $row->terlambat }}</td>
                    <td>{{ $row->pulang_cepat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        Belum ada data absensi
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
