@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Tahun Ajaran</h4>
        <a href="{{ route('admin.tahun-ajaran.create') }}"
           class="btn btn-primary btn-sm">
            + Tambah Tahun Ajaran
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($tahunAjaran as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>
                        @if($row->aktif)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.tahun-ajaran.edit', $row->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4"
                        class="text-center text-muted">
                        Belum ada Tahun Ajaran
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
