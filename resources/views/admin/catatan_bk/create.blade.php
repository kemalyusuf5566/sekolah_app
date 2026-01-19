@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Catatan BK</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.catatan-bk.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>
                <select name="jenis" class="form-control" required>
                    <option value="pelanggaran">Pelanggaran</option>
                    <option value="konseling">Konseling</option>
                    <option value="pembinaan">Pembinaan</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="ringan">Ringan</option>
                    <option value="sedang">Sedang</option>
                    <option value="berat">Berat</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label>Tindak Lanjut</label>
                <textarea name="tindak_lanjut" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label>Poin</label>
                <input type="number" name="poin" class="form-control" min="0" value="0" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.catatan-bk.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
