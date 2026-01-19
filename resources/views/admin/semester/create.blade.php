@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Semester</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.semester.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tahun Ajaran</label>
                <select name="tahun_ajaran_id"
                        class="form-control @error('tahun_ajaran_id') is-invalid @enderror">
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($tahunAjaran as $ta)
                        <option value="{{ $ta->id }}"
                            {{ old('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->nama }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Semester</label>
                <select name="nama"
                        class="form-control @error('nama') is-invalid @enderror">
                    <option value="">-- Pilih Semester --</option>
                    <option value="ganjil" {{ old('nama')=='ganjil'?'selected':'' }}>
                        Ganjil
                    </option>
                    <option value="genap" {{ old('nama')=='genap'?'selected':'' }}>
                        Genap
                    </option>
                </select>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="aktif"
                        class="form-control @error('aktif') is-invalid @enderror">
                    <option value="0">Non Aktif</option>
                    <option value="1">Aktif</option>
                </select>
                @error('aktif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.semester.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
