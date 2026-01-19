@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Semester</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.semester.update', $semester->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text"
                       class="form-control"
                       value="{{ $semester->tahunAjaran->nama }}"
                       disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Semester</label>
                <input type="text"
                       class="form-control"
                       value="{{ ucfirst($semester->nama) }}"
                       disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="aktif"
                        class="form-control @error('aktif') is-invalid @enderror">
                    <option value="1" {{ $semester->aktif ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ !$semester->aktif ? 'selected' : '' }}>
                        Non Aktif
                    </option>
                </select>
                @error('aktif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.semester.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
