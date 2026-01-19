@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Sikap</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.sikap.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <div class="mb-3">
                    <label class="form-label">Semester Aktif</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $semesterAktif->nama }} ({{ $semesterAktif->tahunAjaran->nama }})"
                        disabled>
                </div>
            </div>

            <div class="form-group mb-3">
                <label>Kategori Sikap</label>
                <select name="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="buruk">Buruk</option>
                    <option value="kurang">Kurang</option>
                    <option value="cukup">Cukup</option>
                    <option value="baik">Baik</option>
                    <option value="sangat baik">Sangat Baik</option>
                </select>
            </div>


            <div class="form-group">
                <label>Deskripsi Sikap</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.sikap.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
