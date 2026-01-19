@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">
Tambah User
</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th>Aksi</th>
</tr>

@foreach($users as $u)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $u->name }}</td>
<td>{{ $u->email }}</td>
<td>{{ $u->role }}</td>
<td>
<a href="{{ route('admin.users.edit',$u->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('admin.users.destroy',$u->id) }}" method="POST" style="display:inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach
</table>

{{ $users->links() }}
@endsection
