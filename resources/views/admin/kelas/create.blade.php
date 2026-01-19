@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<div class="card">
<div class="card-header">
    <h4>Tambah Kelas</h4>
</div>

<div class="card-body">
<form action="{{ route('admin.kelas.store') }}" method="POST">
@csrf

<div class="form-group">
    <label>Nama Kelas</label>
    <input type="text" name="nama_kelas" class="form-control" required>
</div>

<div class="form-group">
    <label>Jurusan</label>
    <input type="text" name="jurusan" class="form-control" required>
</div>

<div class="form-group">
    <label>Tingkat</label>
    <select name="tingkat" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="X">X</option>
        <option value="XI">XI</option>
        <option value="XII">XII</option>
    </select>
</div>

<div class="form-group">
    <label>Wali Kelas</label>
    <select name="wali_guru_id" class="form-control" required>
        <option value="">-- Pilih Guru --</option>
        @foreach($guru as $g)
            <option value="{{ $g->id }}">{{ $g->nama }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
</div>

</div>
@endsection
