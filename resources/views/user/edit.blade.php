<form method="POST" action="{{ route('users.update',$user->id) }}">
@csrf
@method('PUT')

<input name="name" value="{{ $user->name }}">
<input name="email" value="{{ $user->email }}">
<input name="password" placeholder="Kosongkan jika tidak ganti">

<select name="role">
<option {{ $user->role=='admin'?'selected':'' }}>admin</option>
<option {{ $user->role=='guru'?'selected':'' }}>guru</option>
<option {{ $user->role=='bk'?'selected':'' }}>bk</option>
<option {{ $user->role=='walikelas'?'selected':'' }}>walikelas</option>
<option {{ $user->role=='hubin'?'selected':'' }}>hubin</option>
<option {{ $user->role=='bkk'?'selected':'' }}>bkk</option>
</select>

<button>Update</button>
</form>
