@extends('layouts.admin')

@section('content')
<div class="card">
<div class="card-header">
<h3>Tambah Guru</h3>
</div>

<div class="card-body">
<form method="POST" action="{{ route('admin.guru.store') }}">
@csrf

<div class="mb-3">
<label>User</label>
<select name="user_id" class="form-control">
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>NIP</label>
<input type="text" name="nip" class="form-control">
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control">
</div>

<div class="mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option value="L">Laki-laki</option>
<option value="P">Perempuan</option>
</select>
</div>

<div class="mb-3">
<label>Telp</label>
<input type="text" name="telp" class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<button class="btn btn-primary">Simpan</button>
</form>
</div>
</div>
@endsection
