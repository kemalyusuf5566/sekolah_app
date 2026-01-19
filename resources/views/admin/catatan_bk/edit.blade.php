@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Catatan BK</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.catatan-bk.update', $catatan_bk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Siswa</label>
                <select class="form-control" disabled>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}"
                            {{ $catatan_bk->siswa_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $catatan_bk->tanggal->format('Y-m-d') }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>
                <select name="jenis" class="form-control" required>
                    @foreach (['pelanggaran','konseling','pembinaan'] as $j)
                        <option value="{{ $j }}"
                            {{ $catatan_bk->jenis == $j ? 'selected' : '' }}>
                            {{ ucfirst($j) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    @foreach (['ringan','sedang','berat'] as $k)
                        <option value="{{ $k }}"
                            {{ $catatan_bk->kategori == $k ? 'selected' : '' }}>
                            {{ ucfirst($k) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required>{{ $catatan_bk->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label>Tindak Lanjut</label>
                <textarea name="tindak_lanjut" class="form-control" rows="2">{{ $catatan_bk->tindak_lanjut }}</textarea>
            </div>

            <div class="mb-3">
                <label>Poin</label>
                <input type="number" name="poin"
                       value="{{ $catatan_bk->poin }}"
                       class="form-control" min="0" required>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.catatan-bk.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
