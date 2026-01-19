@extends('layouts.admin')

@section('content')
<form method="POST" action="{{ route('admin.siswa.update', $siswa) }}">
@csrf @method('PUT')

@include('admin.siswa.form')

<button class="btn btn-primary">Update</button>
</form>
@endsection
