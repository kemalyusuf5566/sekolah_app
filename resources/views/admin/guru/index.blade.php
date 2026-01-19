@extends('layouts.admin')

@section('content')
<div class="card">
<div class="card-header">
    <h3>Data Guru</h3>
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary btn-sm float-end">Tambah</a>
</div>

<div class="card-body">
<table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>NIP</th>
<th>Nama</th>
<th>Gender</th>
<th>Telp</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($gurus as $g)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $g->nip }}</td>
<td>{{ $g->nama }}</td>
<td>{{ $g->gender }}</td>
<td>{{ $g->telp }}</td>
<td>
<a href="{{ route('admin.guru.edit',$g->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('admin.guru.destroy',$g->id) }}" method="POST" style="display:inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>

{{ $gurus->links() }}
</div>
</div>
@endsection
