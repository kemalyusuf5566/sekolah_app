@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<a href="{{ route('admin.kelas.create') }}" class="btn btn-primary mb-3">
    + Tambah Kelas
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th>Tingkat</th>
                    <th>Wali Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kelas as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama_kelas }}</td>
                    <td>{{ $row->jurusan }}</td>
                    <td>{{ $row->tingkat }}</td>
                    <td>{{ $row->wali->nama ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.kelas.edit',$row->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.kelas.destroy',$row->id) }}" 
                              method="POST" 
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $kelas->links() }}
    </div>
</div>

</div>
@endsection
