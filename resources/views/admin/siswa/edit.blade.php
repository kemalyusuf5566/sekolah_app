@extends('layouts.admin')

@section('content')
<div class="container-fluid">

<div class="card">
<div class="card-header">
    <h4>Edit Siswa</h4>
</div>

<div class="card-body">

<form action="{{ route('admin.siswa.update',$siswa->id) }}" method="POST">
@csrf
@method('PUT')

<div class="form-group">
    <label>NIS</label>
    <input type="text" 
           name="nis" 
           class="form-control" 
           value="{{ $siswa->nis }}" required>
</div>

<div class="form-group">
    <label>Nama</label>
    <input type="text" 
           name="nama" 
           class="form-control" 
           value="{{ $siswa->nama }}" required>
</div>

<div class="form-group">
    <label>Gender</label>
    <select name="gender" class="form-control" required>
        <option value="L" {{ $siswa->gender=='L'?'selected':'' }}>
            Laki-laki
        </option>
        <option value="P" {{ $siswa->gender=='P'?'selected':'' }}>
            Perempuan
        </option>
    </select>
</div>

<div class="form-group">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control" required>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}"
            {{ $siswa->kelas_id==$k->id?'selected':'' }}>
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Update</button>

<a href="{{ route('admin.siswa.index') }}" 
   class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

</div>
@endsection
