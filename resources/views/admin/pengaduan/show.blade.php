@extends('admin.layout')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h3 text-gray-800">Detail Pengaduan</h1>
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <!-- DETAIL -->
    <div class="col-md-8">
        <div class="card card-custom mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Pengaduan</h6>
            </div>
            <div class="card-body">
                <p><strong>Kode Tracking:</strong> {{ $pengaduan->kode_tracking }}</p>
                <p><strong>Nama Pelapor:</strong> {{ $pengaduan->nama_pelapor }}</p>
                <p><strong>Email:</strong> {{ $pengaduan->email }}</p>
                <p><strong>Telepon:</strong> {{ $pengaduan->telepon }}</p>
                <hr>
                <p><strong>Judul:</strong> {{ $pengaduan->judul_pengaduan }}</p>
                <p><strong>Kategori:</strong> {{ ucfirst($pengaduan->kategori) }}</p>
                <p><strong>Alamat:</strong> {{ $pengaduan->alamat }}</p>
                <p><strong>Lokasi Detail:</strong> {{ $pengaduan->lokasi }}</p>
                <p><strong>Isi Pengaduan:</strong></p>
                <p>{{ $pengaduan->isi_pengaduan }}</p>
            </div>
        </div>
    </div>

    <!-- FOTO + STATUS + TANGGAPAN -->
    <div class="col-md-4">
        <div class="card card-custom mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Bukti Foto</h6>
            </div>
            <div class="card-body text-center">
                @if($pengaduan->bukti_foto)
                    <a href="{{ asset('storage/bukti_pengaduan/'.$pengaduan->bukti_foto) }}" target="_blank">
                        <img src="{{ asset('storage/bukti_pengaduan/'.$pengaduan->bukti_foto) }}"
                             alt="Bukti foto"
                             style="max-width: 100%; height: auto; border-radius: 4px;">
                    </a>
                @else
                    <p class="text-muted">Tidak ada bukti foto.</p>
                @endif
            </div>
        </div>

        <div class="card card-custom mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Status Pengaduan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pengaduan.show', $pengaduan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="belum_ditangani" {{ $pengaduan->status == 'belum_ditangani' ? 'selected' : '' }}>Belum Diproses</option>
                            <option value="diproses"         {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="selesai"          {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Tanggapan / Tindakan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="tanggapan" class="form-control" rows="4" placeholder="Tulis tanggapan...">{{ old('tanggapan', $pengaduan->tindakan) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Simpan Tanggapan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
