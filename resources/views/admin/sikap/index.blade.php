@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Data Sikap Siswa</h4>
        <a href="{{ route('admin.sikap.create') }}" class="btn btn-primary btn-sm">
            Tambah
        </a>
    </div>

    <div class="card-body">

        {{-- INFO SEMESTER AKTIF --}}
        @if($semesterAktif)
        <div class="alert alert-info mb-3">
            Menampilkan data untuk
            <strong>{{ ucfirst($semesterAktif->nama) }}</strong>
            —
            Tahun Ajaran
            <strong>{{ $semesterAktif->tahunAjaran->nama }}</strong>
        </div>
        @endif
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    {{-- <th>Semester</th>
                    <th>Tahun Ajaran</th> --}}
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sikap as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    {{-- <td>{{ $item->semester->nama }}</td>
                    <td>{{ $item->semester->tahunAjaran->nama }}</td> --}}
                    <td>{{ ucfirst($item->kategori) }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>
                        <a href="{{ route('admin.sikap.edit', $item->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.sikap.destroy', $item->id) }}"
                              method="POST" style="display:inline;">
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

        {{ $sikap->links() }}
    </div>
</div>
@endsection
