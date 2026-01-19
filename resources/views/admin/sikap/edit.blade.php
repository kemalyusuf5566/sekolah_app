@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Sikap</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.sikap.update', $sikap->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- SISWA --}}
            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    @foreach ($siswa as $item)
                        <option value="{{ $item->id }}"
                            {{ $sikap->siswa_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- SEMESTER AKTIF (READONLY) --}}
            <div class="mb-3">
                <label class="form-label">Semester</label>
                <input type="text"
                    class="form-control"
                    value="{{ ucfirst($sikap->semester->nama) }} ({{ $sikap->semester->tahunAjaran->nama }})"
                    disabled>
            </div>

            {{-- KATEGORI --}}
            <div class="mb-3">
                <label class="form-label">Kategori Sikap</label>
                <select name="kategori" class="form-control" required>
                    <option value="buruk" {{ $sikap->kategori == 'buruk' ? 'selected' : '' }}>
                        Buruk
                    </option>
                    <option value="kurang" {{ $sikap->kategori == 'kurang' ? 'selected' : '' }}>
                        Kurang
                    </option>
                    <option value="cukup" {{ $sikap->kategori == 'cukup' ? 'selected' : '' }}>
                        Cukup
                    </option>
                    <option value="baik" {{ $sikap->kategori == 'baik' ? 'selected' : '' }}>
                        Baik
                    </option>
                    <option value="sangat_baik" {{ $sikap->kategori == 'sangat_baik' ? 'selected' : '' }}>
                        Sangat Baik
                    </option>
                </select>
            </div>

            {{-- DESKRIPSI --}}
            <div class="mb-3">
                <label class="form-label">Deskripsi Sikap</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4">{{ $sikap->deskripsi }}</textarea>
            </div>

            {{-- ACTION --}}
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.sikap.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
