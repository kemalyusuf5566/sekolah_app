@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Tahun Ajaran</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.tahun-ajaran.store') }}"
              method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Tahun Ajaran</label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       placeholder="Contoh: 2025/2026"
                       value="{{ old('nama') }}">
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
            <a href="{{ route('admin.tahun-ajaran.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
