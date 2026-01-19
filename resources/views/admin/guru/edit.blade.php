@extends('layouts.admin')

@section('content')
<div class="card">
<div class="card-header">
<h3>Edit Guru</h3>
</div>

<div class="card-body">
<form method="POST" action="{{ route('admin.guru.update',$guru->id) }}">
@csrf
@method('PUT')

<div class="mb-3">
<label>NIP</label>
<input type="text" name="nip" class="form-control" value="{{ $guru->nip }}">
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="{{ $guru->nama }}">
</div>

<div class="mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option value="L" @selected($guru->gender=='L')>L</option>
<option value="P" @selected($guru->gender=='P')>P</option>
</select>
</div>

<div class="mb-3">
<label>Telp</label>
<input type="text" name="telp" class="form-control" value="{{ $guru->telp }}">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control">{{ $guru->alamat }}</textarea>
</div>

<button class="btn btn-primary">Update</button>
</form>
</div>
</div>
@endsection
