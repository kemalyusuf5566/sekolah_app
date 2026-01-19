@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Data Semester</h4>
        <a href="{{ route('admin.semester.create') }}"
           class="btn btn-primary btn-sm">
            + Tambah Semester
        </a>
    </div>

    <div class="card-body table-responsive" style="max-height: 500px;">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($semester as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->tahunAjaran->nama }}</td>
                    <td>{{ ucfirst($row->nama) }}</td>
                    <td>
                        @if($row->aktif)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.semester.edit', $row->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
            @endforeach

            @if($semester->count() == 0)
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Belum ada data semester
                    </td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
