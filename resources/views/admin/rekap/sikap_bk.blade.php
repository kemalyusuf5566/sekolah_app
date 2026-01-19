@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>
            Rekap Sikap & Catatan BK
            <small class="text-muted">
                ({{ $semesterAktif->nama }} - {{ $semesterAktif->tahunAjaran->nama }})
            </small>
        </h4>
        <a href="{{ route('admin.rekap.sikap-bk.excel') }}"
        class="btn btn-success btn-sm">
        Export Excel
        </a>
        <a href="{{ route('admin.rekap.sikap-bk.pdf') }}"
        class="btn btn-danger btn-sm">
            Export PDF
        </a>

    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Siswa</th>
                    <th width="20%">Sikap</th>
                    <th width="10%">Total Poin BK</th>
                    <th width="30%">Catatan BK</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($data as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>

                    {{-- SIKAP --}}
                    <td>
                        @forelse ($row->sikap as $s)
                            <span class="badge bg-primary">{{ $s->kategori }}</span>
                        @empty
                            <span class="text-muted">-</span>
                        @endforelse
                    </td>

                    {{-- TOTAL POIN --}}
                    <td>
                        {{ $row->catatanBk->sum('poin') }}
                    </td>

                    {{-- CATATAN --}}
                    <td>
                        @forelse ($row->catatanBk as $bk)
                            <div>
                                • {{ ucfirst($bk->jenis) }} ({{ $bk->poin }} poin)
                            </div>
                        @empty
                            <span class="text-muted">-</span>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
