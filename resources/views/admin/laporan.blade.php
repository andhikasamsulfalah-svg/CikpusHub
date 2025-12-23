@extends('admin.layout')

@section('title', 'Laporan Pengaduan')
@section('page_title','Laporan Pengaduan')
@section('breadcrumb','Laporan')


@section('content')
<h1 class="h3 mb-4 text-gray-800">Laporan Pengaduan</h1>

{{-- FILTER --}}
<form method="GET" action="{{ route('admin.laporan') }}" class="card card-body mb-4">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input
                type="date"
                name="tanggal_mulai"
                class="form-control"
                value="{{ request('tanggal_mulai') }}"
            >
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Selesai</label>
            <input
                type="date"
                name="tanggal_selesai"
                class="form-control"
                value="{{ request('tanggal_selesai') }}"
            >
        </div>
        <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua</option>
                <option value="infrastruktur" {{ request('kategori')=='infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                <option value="pelayanan" {{ request('kategori')=='pelayanan' ? 'selected' : '' }}>Pelayanan Publik</option>
                <option value="lingkungan" {{ request('kategori')=='lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                <option value="keamanan" {{ request('kategori')=='keamanan' ? 'selected' : '' }}>Keamanan</option>
                <option value="lainnya" {{ request('kategori')=='lainnya' ? 'selected' : '' }}>Lainnya</option>
                {{-- tambah kategori lain --}}
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="belum_ditangani" {{ request('status')=='belum_ditangani' ? 'selected' : '' }}>Belum Ditangani</option>
                <option value="diproses" {{ request('status')=='diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">
            <i class="fas fa-filter me-1"></i>Filter
        </button>
        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary">Reset</a>
        {{-- <a href="#" class="btn btn-success ms-auto">Export PDF</a> --}}
    </div>
</form>

{{-- RINGKASAN --}}
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="text-xs text-uppercase text-muted mb-1">Total</div>
                <div class="h5 mb-0">{{ $total }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="text-xs text-uppercase text-muted mb-1">Belum Ditangani</div>
                <div class="h5 mb-0">{{ $belum }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="text-xs text-uppercase text-muted mb-1">Diproses</div>
                <div class="h5 mb-0">{{ $diproses }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="text-xs text-uppercase text-muted mb-1">Selesai</div>
                <div class="h5 mb-0">{{ $selesai }}</div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-between mb-3">
    <h5 class="fw-bold">Laporan Pengaduan</h5>

    <a href="{{ route('admin.laporan.export.pdf', request()->query()) }}"
       class="btn btn-danger">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>
</div>


{{-- TABEL LAPORAN --}}
<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
              <tbody>
@forelse($pengaduan as $item)
<tr>
    {{-- NOMOR --}}
    <td>{{ $pengaduan->firstItem() + $loop->index }}</td>

    {{-- TANGGAL --}}
    <td>{{ $item->created_at->format('d-m-Y') }}</td>

    {{-- PELAPOR --}}
    <td>{{ $item->nama_pelapor }}</td>

    {{-- JUDUL --}}
    <td>{{ $item->judul_pengaduan }}</td>

    {{-- KATEGORI --}}
    <td>{{ ucfirst($item->kategori) }}</td>

    {{-- LOKASI --}}
    <td>{{ $item->lokasi }}</td>

    {{-- STATUS --}}
    <td>
        <span class="badge 
            @if($item->status == 'selesai') bg-success
            @elseif($item->status == 'diproses') bg-warning text-dark
            @else bg-secondary
            @endif
        ">
            {{ ucfirst(str_replace('_',' ', $item->status)) }}
        </span>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted">
        Tidak ada data untuk filter ini
    </td>
</tr>
@endforelse
</tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $pengaduan->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
