@extends('layouts.admin')

@section('content')
<form method="POST" action="{{ route('admin.users.update',$user->id) }}">
@csrf
@method('PUT')

<input class="form-control mb-2" name="name" value="{{ $user->name }}">

<input class="form-control mb-2" name="email" value="{{ $user->email }}">

<input class="form-control mb-2" name="password" placeholder="Kosongkan jika tidak diubah">

<select name="role" class="form-control mb-2">
@foreach(['admin','guru','bk','walikelas','hubin','bkk'] as $r)
<option value="{{ $r }}" 
{{ $user->role==$r?'selected':'' }}>
{{ $r }}
</option>
@endforeach
</select>

<button class="btn btn-primary">Update</button>
</form>
@endsection
