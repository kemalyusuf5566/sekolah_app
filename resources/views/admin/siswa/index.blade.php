@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<a href="{{ route('admin.siswa.create') }}" class="btn btn-primary mb-3">
    + Tambah Siswa
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
<div class="card-body">

<table class="table table-bordered table-sm">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Gender</th>
    <th>Kelas</th>
    <th>Total Poin BK</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($siswa as $row)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $row->nis }}</td>
    <td>{{ $row->nama }}</td>
    <td>{{ $row->gender }}</td>
    <td>{{ $row->kelas->nama_kelas ?? '-' }}</td>

    {{-- TOTAL POIN BK --}}
    <td class="fw-bold 
        @if($row->total_poin >= 50) text-danger
        @elseif($row->total_poin >= 25) text-warning
        @else text-success
        @endif
    ">
        {{ $row->total_poin ?? 0 }}
    </td>

    <td>
        <a href="{{ route('admin.siswa.edit',$row->id) }}" 
           class="btn btn-sm btn-warning">Edit</a>

        <form action="{{ route('admin.siswa.destroy',$row->id) }}" 
              method="POST" style="display:inline">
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

{{ $siswa->links() }}

</div>
</div>

</div>
@endsection
