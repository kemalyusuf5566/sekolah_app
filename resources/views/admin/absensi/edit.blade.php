@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Absensi</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.absensi.update', $absensi->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}"
                            {{ $absensi->siswa_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                    value="{{ $absensi->tanggal }}"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status"
                        class="form-control"
                        required>
                    <option value="H" {{ $absensi->status == 'H' ? 'selected' : '' }}>Hadir</option>
                    <option value="A" {{ $absensi->status == 'A' ? 'selected' : '' }}>Alfa</option>
                    <option value="I" {{ $absensi->status == 'I' ? 'selected' : '' }}>Izin</option>
                    <option value="S" {{ $absensi->status == 'S' ? 'selected' : '' }}>Sakit</option>
                    <option value="T" {{ $absensi->status == 'T' ? 'selected' : '' }}>Terlambat</option>
                    <option value="P" {{ $absensi->status == 'P' ? 'selected' : '' }}>Pulang Cepat</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan"
                    class="form-control">{{ $absensi->keterangan }}</textarea>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('admin.absensi.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
