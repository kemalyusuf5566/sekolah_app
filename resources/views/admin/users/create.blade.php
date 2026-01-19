@extends('layouts.admin')

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}">
@csrf

<input class="form-control mb-2" name="name" placeholder="Nama">

<input class="form-control mb-2" name="email" placeholder="Email">

<input class="form-control mb-2" name="password" placeholder="Password">

<select name="role" class="form-control mb-2">
<option value="">-- Pilih Role --</option>
<option value="admin">Admin</option>
<option value="guru">Guru</option>
<option value="bk">BK</option>
<option value="walikelas">Wali Kelas</option>
<option value="hubin">Hubin</option>
<option value="bkk">BKK</option>
</select>

<button class="btn btn-success">Simpan</button>
</form>
@endsection
