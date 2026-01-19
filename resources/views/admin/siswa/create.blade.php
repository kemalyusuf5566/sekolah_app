@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<div class="card">
<div class="card-header">
    <h4>Tambah Siswa</h4>
</div>

<div class="card-body">

<form action="{{ route('admin.siswa.store') }}" method="POST">
@csrf

<div class="form-group">
    <label>NIS</label>
    <input type="text" name="nis" 
           class="form-control" required>
</div>

<div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" 
           class="form-control" required>
</div>

<div class="form-group">
    <label>Gender</label>
    <select name="gender" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>
</div>

<div class="form-group">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('admin.siswa.index') }}" 
   class="btn btn-secondary">
    Kembali
</a>

</form>

</div>
</div>

</div>
@endsection
