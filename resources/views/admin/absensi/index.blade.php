@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Data Absensi</h4>
        <a href="{{ route('admin.absensi.create') }}" class="btn btn-primary btn-sm">
            + Tambah Absensi
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Semester</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($absensi as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->siswa->nama }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->tanggal }}</td>
                    <td>{{ $row->semester->nama }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td>
                        <a href="{{ route('admin.absensi.edit', $row->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.absensi.destroy', $row->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <!-- KETERANGAN STATUS -->
        <div class="mt-3">
            <strong>Keterangan Status:</strong>
            <ul class="mb-0">
                <li><b>H</b> - Hadir</li>
                <li><b>A</b> - Alfa</li>
                <li><b>I</b> - Izin</li>
                <li><b>S</b> - Sakit</li>
                <li><b>T</b> - Terlambat</li>
                <li><b>P</b> - Pulang Cepat</li>
            </ul>
        </div>

    </div>
</div>
@endsection
