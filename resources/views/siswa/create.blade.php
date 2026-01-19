@extends('layouts.admin')

@section('content')
<form method="POST" action="{{ route('admin.siswa.store') }}">
@csrf

@include('admin.siswa.form')

<button class="btn btn-primary">Simpan</button>
</form>
@endsection
