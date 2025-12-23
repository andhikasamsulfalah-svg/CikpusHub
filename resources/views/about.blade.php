@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<style>
    .about-hero {
        padding: 120px 0 80px;
        background: linear-gradient(
            rgba(0,0,0,0.55),
            rgba(0,0,0,0.55)
        ),
        url('{{ asset("images/backgrounds/hero-bg.jpg") }}') center/cover no-repeat;
        color: #fff;
        text-align: center;
    }

    .about-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    }

    .about-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #76726C, #5f5b56);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .value-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 30px;
        height: 100%;
        transition: .3s;
    }

    .value-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }
</style>

<!-- ================= HERO ================= -->
<section class="about-hero">
    <div class="container">
        <h1 class="fw-bold">Tentang CikpusHub</h1>
        <p class="mt-3 fs-5">
            Platform resmi pengaduan dan aspirasi masyarakat
        </p>
    </div>
</section>

<!-- ================= TENTANG KAMI ================= -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="about-card">

            <h3 class="fw-bold mb-3">Apa itu CikpusHub?</h3>
            <p class="text-muted">
                <strong>CikpusHub</strong> adalah platform digital resmi yang disediakan untuk
                memfasilitasi masyarakat dalam menyampaikan pengaduan, aspirasi,
                serta masukan kepada instansi pemerintah secara <strong>mudah, transparan, dan terintegrasi</strong>.
            </p>

            <p class="text-muted">
                Sistem ini dirancang untuk meningkatkan kualitas pelayanan publik
                melalui pemanfaatan teknologi informasi yang aman dan akuntabel.
            </p>

            <hr class="my-4">

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="about-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h5 class="fw-semibold">Visi</h5>
                    <p class="text-muted">
                        Mewujudkan pelayanan publik yang responsif, transparan,
                        dan berorientasi pada kebutuhan masyarakat.
                    </p>
                </div>

                <div class="col-md-6">
                    <div class="about-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h5 class="fw-semibold">Misi</h5>
                    <ul class="text-muted ps-3">
                        <li>Menyediakan media pengaduan yang mudah diakses</li>
                        <li>Meningkatkan kecepatan dan kualitas tindak lanjut</li>
                        <li>Mendorong partisipasi aktif masyarakat</li>
                        <li>Mewujudkan tata kelola pemerintahan yang baik</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= NILAI ================= -->
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="text-center fw-bold mb-5">Nilai-Nilai Kami</h3>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="value-card text-center">
                    <i class="fas fa-eye fs-2 text-primary mb-3"></i>
                    <h6 class="fw-semibold">Transparansi</h6>
                    <p class="text-muted small">
                        Proses pengaduan dapat dipantau secara terbuka.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="value-card text-center">
                    <i class="fas fa-shield-alt fs-2 text-success mb-3"></i>
                    <h6 class="fw-semibold">Keamanan</h6>
                    <p class="text-muted small">
                        Data pengguna dilindungi dengan standar keamanan tinggi.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="value-card text-center">
                    <i class="fas fa-handshake fs-2 text-warning mb-3"></i>
                    <h6 class="fw-semibold">Integritas</h6>
                    <p class="text-muted small">
                        Menjunjung tinggi etika dan kejujuran pelayanan.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="value-card text-center">
                    <i class="fas fa-users fs-2 text-info mb-3"></i>
                    <h6 class="fw-semibold">Partisipatif</h6>
                    <p class="text-muted small">
                        Masyarakat sebagai mitra pembangunan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= AJAKAN ================= -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h4 class="fw-bold mb-3">Mari Bersama Membangun Pelayanan Publik yang Lebih Baik</h4>
        <p class="text-muted mb-4">
            Sampaikan laporan, aspirasi, dan masukan Anda melalui CikpusHub.
        </p>
        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-edit me-2"></i>Buat Pengaduan
        </a>
    </div>
</section>

@endsection
