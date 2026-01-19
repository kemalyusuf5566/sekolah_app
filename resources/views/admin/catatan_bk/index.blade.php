@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Catatan BK</h4>
        <a href="{{ route('admin.catatan-bk.create') }}" class="btn btn-primary btn-sm">
            + Tambah Catatan
        </a>
    </div>

    <div class="card-body table-responsive" style="max-height: 500px;">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Siswa</th>
                    <th width="12%">Tanggal</th>
                    <th width="12%">Semester</th>
                    <th width="12%">Jenis</th>
                    <th width="12%">Kategori</th>
                    <th width="8%">Poin</th>
                    <th width="10%">Detail</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($catatan as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->siswa->nama }}</td>
                <td>{{ $row->tanggal->format('d-m-Y') }}</td>
                <td>
                    @if($row->semester)
                        {{ ucfirst($row->semester->nama) }}
                        <br>
                        <small class="text-muted">
                            {{ $row->semester->tahunAjaran->nama ?? '-' }}
                        </small>
                    @else
                        <span class="text-muted fst-italic">
                            Belum ditentukan
                        </span>
                    @endif
                </td>
                <td>{{ ucfirst($row->jenis) }}</td>
                <td>{{ ucfirst($row->kategori) }}</td>
                <td>{{ $row->poin }}</td>
                <td class="text-center">
                    <button class="btn btn-info btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#detailModal{{ $row->id }}">
                        Lihat
                    </button>
                </td>
                <td>
                    <a href="{{ route('admin.catatan-bk.edit', $row->id) }}"
                    class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.catatan-bk.destroy', $row->id) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>

            {{-- MODAL --}}
            <div class="modal fade" id="detailModal{{ $row->id }}">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Catatan BK</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><b>Deskripsi:</b><br>{{ $row->deskripsi }}</p>
                            <hr>
                            <p><b>Tindak Lanjut:</b><br>{{ $row->tindak_lanjut ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">
                    Belum ada catatan BK
                </td>
            </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
