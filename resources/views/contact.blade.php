@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
<div class="container py-5 mt-4">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Kontak Kami</h1>
                <p class="lead text-muted">Butuh bantuan? Hubungi kami melalui channel berikut</p>
            </div>

            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="text-primary mb-4">Informasi Kontak</h4>
                            
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Alamat Kantor</h6>
                                    <p class="text-muted mb-0">
                                        Kantor Pemerintah Kabupaten Bekasi
                                        Kompleks Perkantoran Pemda Kabupaten Bekasi
                                        Jl. Raya Industri No.1, Cikarang Pusat, Jawa Barat 17530

                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Telepon</h6>
                                    <p class="text-muted mb-0">(021) 1234-5678</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted mb-0">layanan@layanankita.go.id</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">WhatsApp</h6>
                                    <p class="text-muted mb-0">0812-3456-7890</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Jam Operasional</h6>
                                    <p class="text-muted mb-0">
                                        Senin - Jumat: 08:00 - 16:00 WIB<br>
                                        Sabtu: 08:00 - 12:00 WIB
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="text-primary mb-4">Kirim Pesan</h4>
                            <form id="contactForm">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" required placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" required placeholder="contoh@email.com">
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone" placeholder="08xxxxxxxxxx">
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label fw-semibold">Subjek <span class="text-danger">*</span></label>
                                    <select class="form-select" id="subject" required>
                                        <option value="">Pilih subjek</option>
                                        <option value="pengaduan">Pengaduan</option>
                                        <option value="aspirasi">Aspirasi</option>
                                        <option value="bantuan">Bantuan Teknis</option>
                                        <option value="kerjasama">Kerjasama</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label fw-semibold">Pesan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" rows="5" required placeholder="Tulis pesan Anda di sini..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="card shadow border-0 mt-5">
                <div class="card-body p-4">
                    <h4 class="text-primary mb-4">Lokasi Kantor</h4>
                    <div class="bg-light rounded p-5 text-center">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <i class="fas fa-map-marked-alt fa-4x text-primary mb-3"></i>
                                <h5 class="text-primary">Kantor LayananKita</h5>
                                <p class="text-muted mb-0">
                                    Kantor Pemerintah Kabupaten Bekasi
Kompleks Perkantoran Pemda Kabupaten Bekasi
Jl. Raya Industri No.1, Cikarang Pusat, Jawa Barat 17530

                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="map-placeholder bg-white rounded p-4 border">
                                    <i class="fas fa-map fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-2">Peta Lokasi</p>
                                    <small class="text-muted">[Integrasi Google Maps dapat ditambahkan kemudian]</small>
                                    <div class="mt-3">
                                        <a href="#" class="btn btn-outline-primary btn-sm me-2">
                                            <i class="fas fa-directions me-1"></i>Petunjuk Arah
                                        </a>
                                        <a href="#" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-street-view me-1"></i>Street View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="card shadow border-0 mt-5">
                <div class="card-body p-4">
                    <h4 class="text-primary mb-4">Pertanyaan Umum</h4>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimana cara melaporkan pengaduan?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Anda dapat melaporkan pengaduan melalui menu "Buat Pengaduan" di website kami. Isi form dengan data yang lengkap dan benar, lalu submit. Anda akan mendapatkan kode tracking untuk memantau status pengaduan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Berapa lama proses penanganan pengaduan?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Proses penanganan biasanya memakan waktu 3-7 hari kerja, tergantung kompleksitas masalah. Anda dapat memantau perkembangan melalui menu "Cek Status" dengan kode tracking yang diberikan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Apakah data saya akan dijaga kerahasiaannya?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, semua data pribadi Anda akan dijaga kerahasiaannya sesuai dengan peraturan perlindungan data pribadi. Data hanya akan digunakan untuk keperluan penanganan pengaduan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi form
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const message = document.getElementById('message').value;
        
        if (!name || !email || !message) {
            alert('Harap lengkapi semua field yang wajib diisi!');
            return;
        }
        
        // Simulasi pengiriman berhasil
        alert('Pesan Anda telah terkirim! Kami akan membalas dalam 1x24 jam.');
        this.reset();
    });
</script>
@endsection
@endsection