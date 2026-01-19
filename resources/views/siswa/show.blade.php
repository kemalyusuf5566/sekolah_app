@extends('layouts.admin')

@section('content')
<table class="table table-bordered">
    <tr><th>NIS</th><td>{{ $siswa->nis }}</td></tr>
    <tr><th>Nama</th><td>{{ $siswa->nama }}</td></tr>
    <tr><th>JK</th><td>{{ $siswa->jk }}</td></tr>
    <tr><th>Kelas</th><td>{{ $siswa->kelas->nama }}</td></tr>
    <tr><th>Alamat</th><td>{{ $siswa->alamat }}</td></tr>
    <tr><th>No HP</th><td>{{ $siswa->no_hp }}</td></tr>
    <tr><th>Total Poin BK</th><td>{{ $row->total_poin ?? 0 }}</td></tr>
</table>

<a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
    Kembali
</a>
@endsection
