<form method="POST" action="{{ route('users.store') }}">
@csrf

<input name="name" placeholder="Nama">
<input name="email" placeholder="Email">
<input name="password" type="password">

<select name="role">
<option>admin</option>
<option>guru</option>
<option>bk</option>
<option>walikelas</option>
<option>hubin</option>
<option>bkk</option>
</select>

<button>Simpan</button>
</form>
