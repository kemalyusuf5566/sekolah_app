@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Tahun Ajaran</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.tahun-ajaran.update', $tahunAjaran->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Tahun Ajaran</label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $tahunAjaran->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="aktif"
                        class="form-control @error('aktif') is-invalid @enderror">
                    <option value="1"
                        {{ $tahunAjaran->aktif ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ !$tahunAjaran->aktif ? 'selected' : '' }}>
                        Non Aktif
                    </option>
                </select>
                @error('aktif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.tahun-ajaran.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
