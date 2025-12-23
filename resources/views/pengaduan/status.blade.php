@extends('layouts.app')

@section('title', 'Cek Status Pengaduan')

@section('content')

<style>
    .status-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .status-card {
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,.15);
        overflow: hidden;
    }

    .status-header {
        background: linear-gradient(135deg, #0dcaf0, #0bbcd6);
        color: #fff;
        padding: 20px 25px;
        font-weight: 600;
    }

    .status-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 25px;
        font-size: .9rem;
    }

    .status-step {
        text-align: center;
        flex: 1;
        position: relative;
    }

    .status-step::after {
        content: '';
        position: absolute;
        top: 18px;
        right: -50%;
        width: 100%;
        height: 2px;
        background: #e5e7eb;
        z-index: 0;
    }

    .status-step:last-child::after {
        display: none;
    }

    .step-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e5e7eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
        z-index: 1;
        position: relative;
    }

    .step-active .step-icon {
        background: #0dcaf0;
        color: white;
    }

    .info-box {
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
    }

    .timeline {
        border-left: 3px solid #0dcaf0;
        padding-left: 20px;
        margin-top: 20px;
    }

    .timeline-item {
        margin-bottom: 20px;
    }

    .timeline-item span {
        font-size: .85rem;
        color: #64748b;
    }
    

    .tracking-chip {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: #0dcaf0;
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: .5px;
}


.status-badge {
    padding: 6px 14px;
    border-radius: 999px;
    font-size: .85rem;
    font-weight: 600;
    color: #fff;
}

/* warna status */
.status-belum_ditangani { background: #f59e0b; }
.status-diproses        { background: #0dcaf0; }
.status-selesai         { background: #22c55e; }

</style>

<div class="container status-wrapper">
    <div class="row justify-content-center w-100">

        <!-- FORM CEK STATUS -->
        <div class="col-lg-7 mb-4">
            <div class="status-card">

                <div class="status-header">
                    <i class="fas fa-search me-2"></i> Cek Status Pengaduan
                </div>

                <div class="p-4">

                    <!-- STEP INFO -->
                    <div class="status-steps">
                        <div class="status-step step-active">
                            <div class="step-icon"><i class="fas fa-edit"></i></div>
                            <div>Input Kode</div>
                        </div>
                        <div class="status-step">
                            <div class="step-icon"><i class="fas fa-cogs"></i></div>
                            <div>Diproses</div>
                        </div>
                        <div class="status-step">
                            <div class="step-icon"><i class="fas fa-check"></i></div>
                            <div>Selesai</div>
                        </div>
                    </div>

                    <form action="{{ route('pengaduan.cekStatus') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Tracking</label>
                            <input type="text" name="kode_tracking"
                                   class="form-control"
                                   placeholder="Contoh: LAP20240115001"
                                   required>
                            <small class="text-muted">
                                Kode diberikan saat pengaduan berhasil dikirim
                            </small>
                        </div>

                        <button class="btn btn-info w-100 text-white py-2">
                            <i class="fas fa-search me-1"></i> Cek Status Pengaduan
                        </button>
                    </form>

                    {{-- HASIL STATUS --}}
                    {{-- HASIL STATUS --}}
@isset($pengaduan)
<hr>

<h5 class="fw-bold mt-3 mb-3">Hasil Pengecekan</h5>

<div class="timeline">

<div class="timeline-item">
    <strong>Kode Tracking:</strong>
    <span class="tracking-chip">
        {{ $pengaduan->kode_tracking }}
    </span>
</div>


   <div class="timeline-item">
    <strong>Status:</strong>
    <span class="status-badge status-{{ $pengaduan->status }}">
        {{ ucfirst(str_replace('_',' ', $pengaduan->status)) }}
    </span>
</div>

    <div class="timeline-item">
        <strong>Judul Pengaduan:</strong>
        <div class="text-muted mt-1">
            {{ $pengaduan->judul_pengaduan }}
        </div>
    </div>

    <div class="timeline-item">
        <strong>Deskripsi Pengaduan:</strong>
        <div class="text-muted mt-1">
            {{ $pengaduan->isi_pengaduan }}
        </div>
    </div>

    <div class="timeline-item">
        <strong>Tanggal Lapor:</strong>
        <div class="text-muted mt-1">
            {{ $pengaduan->created_at->format('d M Y, H:i') }}
        </div>
    </div>

</div>
@endisset


                </div>
            </div>
        </div>

        <!-- INFO & BANTUAN -->
        <div class="col-lg-5 mb-4">
            <div class="info-box">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>
                    Informasi & Bantuan
                </h5>

                <ul class="list-unstyled mb-3">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan kode tracking yang valid
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-warning me-2"></i>
                        Proses membutuhkan waktu sesuai jenis laporan
                    </li>
                    <li>
                        <i class="fas fa-lock text-primary me-2"></i>
                        Data pengaduan bersifat rahasia
                    </li>
                </ul>

                <div class="mt-4">
                    <p class="fw-semibold mb-2">Butuh bantuan?</p>
                    <a href="mailto:layanan@cikpushub.id" class="btn btn-outline-primary btn-sm me-2">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                    <a href="https://wa.me/6281234567890" class="btn btn-success btn-sm">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

