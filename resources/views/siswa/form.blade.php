<div class="form-group">
    <label>NIS</label>
    <input type="text" name="nis" class="form-control"
        value="{{ old('nis', $siswa->nis ?? '') }}">
</div>

<div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control"
        value="{{ old('nama', $siswa->nama ?? '') }}">
</div>

<div class="form-group">
    <label>Jenis Kelamin</label>
    <select name="jk" class="form-control">
        <option value="L" {{ old('jk', $siswa->jk ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ old('jk', $siswa->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
    </select>
</div>

<div class="form-group">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control">
        @foreach($kelas as $k)
            <option value="{{ $k->id }}"
                {{ old('kelas_id', $siswa->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                {{ $k->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>No HP</label>
    <input type="text" name="no_hp" class="form-control"
        value="{{ old('no_hp', $siswa->no_hp ?? '') }}">
</div>
