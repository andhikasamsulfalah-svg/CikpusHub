@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<style>
/* ================= HERO ================= */
.hero-section {
    position: relative;
    min-height: 92vh;
    background: linear-gradient(
        rgba(15, 23, 42, 0.55),
        rgba(15, 23, 42, 0.55)
    ),
    url('{{ asset("images/public/images/herosection.png") }}') center/cover no-repeat;
    display: flex;
    align-items: center;
}

.hero-box {
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(14px);
    border-radius: 24px;
    padding: 48px;
    border: 1px solid rgba(255,255,255,0.25);
}

.hero-title {
    font-size: 3.4rem;
    font-weight: 700;
    color: #fff;
}

.hero-sub {
    color: #e5e7eb;
    font-size: 1.25rem;
}

.btn-hero {
    padding: 14px 28px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 1.05rem;
    transition: .3s;
}

.btn-hero:hover {
    transform: translateY(-3px);
}

/* ================= STAT ================= */
.stat-card {
    background: #fff;
    border-radius: 18px;
    padding: 28px 20px;
    text-align: center;
    transition: .3s;
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0,0,0,.12);
}

.stat-number {
    font-size: 2.4rem;
    font-weight: 700;
}

/* ================= PROSES ================= */
.process-card {
    background: #fff;
    border-radius: 22px;
    padding: 36px 28px;
    text-align: center;
    box-shadow: 0 12px 30px rgba(0,0,0,.08);
    transition: .3s;
}

.process-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 45px rgba(0,0,0,.14);
}

.process-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    color: #fff;
}

/* ================= QUICK ================= */
.quick-box {
    background: linear-gradient(135deg, #e5e7eb, #f8fafc);
    border-radius: 26px;
    padding: 48px;
}

@media (max-width: 768px) {
    .hero-title { font-size: 2.5rem; }
    .hero-box { padding: 32px; }
}
</style>

{{-- ================= HERO ================= --}}
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="hero-box">

                    <img src="{{ asset('images/logocp.png') }}" width="110" class="mb-3">

                    <h1 class="hero-title">CikpusHub</h1>
                    <p class="hero-sub mb-4">
                        Platform resmi pengaduan masyarakat untuk pelayanan publik
                        yang transparan, cepat, dan terintegrasi.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('pengaduan.create') }}" class="btn btn-light btn-hero">
                            <i class="fas fa-edit me-2"></i>Buat Pengaduan
                        </a>

                        <a href="{{ route('pengaduan.status') }}" class="btn btn-outline-light btn-hero">
                            <i class="fas fa-search me-2"></i>Cek Status
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= STATISTIK ================= --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number text-primary">{{ $total }}</div>
                    <p class="text-muted mb-0">Total Pengaduan</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number text-warning">{{ $pending }}</div>
                    <p class="text-muted mb-0">Belum Ditangani</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number text-info">{{ $proses }}</div>
                    <p class="text-muted mb-0">Dalam Proses</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number text-success">{{ $selesai }}</div>
                    <p class="text-muted mb-0">Selesai</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= PROSES ================= --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Alur Proses Pengaduan</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-icon bg-primary">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h5 class="fw-bold">Laporkan</h5>
                    <p class="text-muted">
                        Sampaikan pengaduan Anda secara jelas dan lengkap melalui sistem.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-icon bg-warning">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h5 class="fw-bold">Tindak Lanjut</h5>
                    <p class="text-muted">
                        Laporan akan diverifikasi dan ditindaklanjuti oleh instansi terkait.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="fw-bold">Selesai</h5>
                    <p class="text-muted">
                        Pengaduan diselesaikan dan hasilnya dapat dipantau secara transparan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= QUICK ACTION ================= --}}
<section class="py-5">
    <div class="container">
        <div class="quick-box">
            <div class="row align-items-center">

                <div class="col-md-8">
                    <h3 class="fw-bold mb-2">Butuh Bantuan Cepat?</h3>
                    <p class="text-muted mb-0">
                        Tim kami siap membantu melalui email atau WhatsApp resmi.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="mailto:layanan@cikpushub.id" class="btn btn-outline-primary me-2 btn-hero">
                        <i class="fas fa-envelope me-1"></i>Email
                    </a>

                    <a href="https://wa.me/6281234567890" class="btn btn-success btn-hero">
                        <i class="fab fa-whatsapp me-1"></i>WhatsApp
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
