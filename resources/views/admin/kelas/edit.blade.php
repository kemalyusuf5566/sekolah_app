@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<div class="card">
<div class="card-header">
    <h4>Edit Kelas</h4>
</div>

<div class="card-body">
<form action="{{ route('admin.kelas.update',$kelas->id) }}" method="POST">
@csrf
@method('PUT')

<div class="form-group">
    <label>Nama Kelas</label>
    <input type="text" 
           name="nama_kelas" 
           class="form-control" 
           value="{{ $kelas->nama_kelas }}" 
           required>
</div>

<div class="form-group">
    <label>Jurusan</label>
    <input type="text" 
           name="jurusan" 
           class="form-control" 
           value="{{ $kelas->jurusan }}" 
           required>
</div>

<div class="form-group">
    <label>Tingkat</label>
    <select name="tingkat" class="form-control" required>
        <option value="X" {{ $kelas->tingkat=='X'?'selected':'' }}>X</option>
        <option value="XI" {{ $kelas->tingkat=='XI'?'selected':'' }}>XI</option>
        <option value="XII" {{ $kelas->tingkat=='XII'?'selected':'' }}>XII</option>
    </select>
</div>

<div class="form-group">
    <label>Wali Kelas</label>
    <select name="wali_guru_id" class="form-control" required>
        @foreach($guru as $g)
            <option value="{{ $g->id }}"
                {{ $kelas->wali_guru_id == $g->id ? 'selected' : '' }}>
                {{ $g->nama }}
            </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
</div>

</div>
@endsection
