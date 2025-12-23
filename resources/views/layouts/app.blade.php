<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CikpusHub</title>

    {{-- Bootstrap & Icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">

<style>
/* ===================== ROOT ===================== */
:root {
    --primary: #76726C;
    --primary-dark: #5f5b56;
    --secondary: #D4CEBD;
    --dark: #1e293b;
}

/* ===================== BODY ===================== */
body {
    background-image: url("{{ asset('images/backgrounds/bg cikpus.jpg') }}");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

/* ===================== DARK MODE ===================== */
body.dark-mode {
    background: #0f172a !important;
    color: #e5e7eb;
}

body.dark-mode .navbar {
    background: rgba(15,23,42,0.95) !important;
}

body.dark-mode .nav-link {
    color: #e5e7eb !important;
}

body.dark-mode .nav-link.active {
    background: rgba(255,255,255,.15);
}

body.dark-mode .footer {
    background: linear-gradient(rgba(2,6,23,.95), rgba(2,6,23,.95));
}

/* ===================== NAVBAR ===================== */
.navbar {
    background: rgba(212,206,189,.95);
    backdrop-filter: blur(12px);
    padding: 12px 0;
    transition: .3s ease;
}

.navbar-scrolled {
    padding: 8px 0;
    box-shadow: 0 4px 25px rgba(0,0,0,.15);
}

.logo-img {
    height: 48px;
    transition: .3s;
}

.navbar-scrolled .logo-img {
    height: 40px;
}

.brand-text {
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--dark);
}

.nav-link {
    color: var(--dark) !important;
    padding: 8px 14px !important;
    border-radius: 8px;
    transition: .3s;
}

.nav-link.active,
.nav-link:hover {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: #fff !important;
}

/* ===================== MOBILE MENU ===================== */
#mobileMenu {
    display: none;
}
#mobileMenu.active {
    display: block;
    animation: slideDown .35s ease;
}
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===================== FOOTER ===================== */
.footer {
    background: linear-gradient(
        rgba(30,41,59,.96),
        rgba(15,23,42,.96)
    );
    color: #e5e7eb;
    padding: 60px 0 30px;
    margin-top: 100px;
}

.footer a {
    color: rgba(255,255,255,.75);
    text-decoration: none;
}
.footer a:hover {
    color: #fff;
}

/* ===================== SWEETALERT FIX ===================== */
.swal2-container {
    z-index: 9999 !important;
}




/* ================= CS CHAT ================= */
#cs-float-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #0d6efd, #00c6ff);
    border-radius: 50%;
    color: #fff;
    font-size: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 9998;
    box-shadow: 0 10px 25px rgba(0,0,0,.25);
}

#cs-chat-box {
    position: fixed;
    bottom: 105px;
    right: 25px;
    width: 320px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,.3);
    overflow: hidden;
    z-index: 9999;
    font-size: 14px;
}

.cs-hidden { display: none; }

.cs-header {
    background: #0d6efd;
    color: #fff;
    padding: 12px 15px;
    display: flex;
    justify-content: space-between;
}

.cs-body {
    padding: 12px;
    height: 260px;
    overflow-y: auto;
    background: #f8fafc;
}

.cs-footer {
    display: flex;
    padding: 10px;
    border-top: 1px solid #eee;
}

.cs-footer input {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px;
}

.cs-footer button {
    background: #0d6efd;
    border: none;
    color: white;
    padding: 0 14px;
    border-radius: 8px;
    margin-left: 6px;
}

.cs-bot {
    background: #e5f0ff;
    padding: 8px 12px;
    border-radius: 10px;
    margin-bottom: 8px;
}

.cs-user {
    background: #0d6efd;
    color: white;
    padding: 8px 12px;
    border-radius: 10px;
    margin-bottom: 8px;
    text-align: right;
}

.cs-quick {
    padding: 8px;
    background: #f1f5f9;
    font-size: 12px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

</style>
</head>

<body>

{{-- NAVIGATION --}}
@include('layouts.navigation')

{{-- MAIN CONTENT --}}
<main style="padding-top:90px">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="footer">
    <div class="container">
        <div class="row g-4">

            <!-- Tentang -->
            <div class="col-lg-3 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('images/logocp.png') }}" class="logo-img me-2">
                    <span class="brand-text text-white">CikpusHub</span>
                </div>
                <p class="text-white-80 small">
                    Platform resmi pengaduan dan aspirasi masyarakat
                    untuk pelayanan publik yang transparan, cepat, dan akuntabel.
                </p>
            </div>

            <!-- Menu Cepat -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">Menu Cepat</h5>
                <ul class="list-unstyled small">
                    <li><a href="/" class="text-white-80">Beranda</a></li>
                    <li><a href="/about" class="text-white-80">Tentang Kami</a></li>
                    <li><a href="/pengaduan/create" class="text-white-80">Buat Pengaduan</a></li>
                    <li><a href="/pengaduan/status" class="text-white-80">Cek Status</a></li>
                    <li><a href="/contact" class="text-white-80">Kontak</a></li>
                </ul>
            </div>

            <!-- Ikuti Kami / Hubungi Kami -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">Ikuti & Hubungi Kami</h5>

                <!-- Sosial Media -->
                <div class="mb-3">
                    <a href="https://facebook.com/cikpushub" target="_blank" class="text-white me-3 fs-5">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://instagram.com/cikpushub" target="_blank" class="text-white me-3 fs-5">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://youtube.com/@cikpushub" target="_blank" class="text-white fs-5">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>

                <!-- Kontak -->
                <p class="text-white-80 small mb-2">
                    <i class="fas fa-envelope me-2"></i>
                    <a href="mailto:layanan@cikpushub.id" class="text-white-80">
                        layanan@cikpushub.id
                    </a>
                </p>
                <p class="text-white-80 small mb-0">
                    <i class="fab fa-whatsapp me-2"></i>
                    <a href="https://wa.me/6281234567890" target="_blank" class="text-white-80">
                        0812-3456-7890
                    </a>
                </p>
            </div>

            <!-- Lokasi -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">Lokasi Kami</h5>
                <iframe
                      src="https://www.google.com/maps?q=Kompleks+Perkantoran+Pemda+Kabupaten+Bekasi&output=embed"
                    width="100%"
                    height="150"
                    style="border-radius:10px;border:0;"
                    loading="lazy">
                </iframe>
                <p class="text-white-80 small mt-2 mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Senin – Jumat, 08.00 – 16.00 WIB
                </p>
            </div>

        </div>

        <hr class="border-light my-4">

        <!-- Footer Bottom -->
        <div class="row align-items-center small">
            <div class="col-md-6 text-white-80">
                © {{ date('Y') }} CikpusHub. All rights reserved.
            </div>
            <div class="col-md-6 text-md-end">
                <a href="/kebijakan-privasi" class="text-white-80 me-3">Kebijakan Privasi</a>
                <a href="/disclaimer" class="text-white-80">Disclaimer</a>
            </div>
        </div>
    </div>
</footer>


<!-- ================= CS FLOATING CHAT ================= -->
<div id="cs-float-btn">
    <i class="fas fa-comments"></i>
</div>

<div id="cs-chat-box" class="cs-hidden">
    <div class="cs-header">
        <strong>Customer Service</strong>
        <span id="cs-close">&times;</span>
    </div>

    <div class="cs-body" id="cs-messages">
        <div class="cs-bot">
            👋 Halo! Saya <b>CS Bot CikpusHub</b>.<br>
            Ketik:
            <ul class="mb-0">
                <li><b>lapor</b></li>
                <li><b>status</b></li>
                <li><b>kontak</b></li>
            </ul>
        </div>
    </div>

    <div class="cs-footer">
        <input type="text" id="cs-input" placeholder="Tulis pesan...">
        <button id="cs-send">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>

    <div class="cs-quick">
        <a href="https://wa.me/6281234567890" target="_blank">
            <i class="fab fa-whatsapp me-1"></i> WhatsApp
        </a>
        <a href="mailto:layanan@cikpushub.id">
            <i class="fas fa-envelope me-1"></i> Email
        </a>
        <span>
            <i class="fas fa-clock me-1"></i>
            Senin–Jumat 08.00–16.00 WIB
        </span>
    </div>
</div>



{{-- BOOTSTRAP --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- NAVBAR SCROLL --}}
<script>
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (window.scrollY > 80) nav.classList.add('navbar-scrolled');
    else nav.classList.remove('navbar-scrolled');
});
</script>

{{-- MOBILE MENU --}}
<script>
document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
    document.getElementById('mobileMenu')?.classList.toggle('active');
});
</script>

{{-- DARK MODE --}}
<script>
const darkBtn = document.getElementById('darkModeBtn');
if (localStorage.getItem('darkMode') === 'on') {
    document.body.classList.add('dark-mode');
}
darkBtn?.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem(
        'darkMode',
        document.body.classList.contains('dark-mode') ? 'on' : 'off'
    );
});
</script>

{{-- SWEETALERT TOAST --}}
<script>
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
});

@if(session('success'))
Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
@endif

@if(session('error'))
Toast.fire({ icon: 'error', title: "{{ session('error') }}" });
@endif
</script>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const csBtn = document.getElementById('cs-float-btn');
const csBox = document.getElementById('cs-chat-box');
const csClose = document.getElementById('cs-close');
const csSend = document.getElementById('cs-send');
const csInput = document.getElementById('cs-input');
const csMessages = document.getElementById('cs-messages');

csBtn.onclick = () => csBox.classList.toggle('cs-hidden');
csClose.onclick = () => csBox.classList.add('cs-hidden');

csSend.onclick = sendMessage;
csInput.addEventListener('keypress', e => {
    if (e.key === 'Enter') sendMessage();
});

function sendMessage() {
    const text = csInput.value.trim();
    if (!text) return;

    csMessages.innerHTML += `<div class="cs-user">${text}</div>`;
    csInput.value = '';
    csMessages.scrollTop = csMessages.scrollHeight;

    setTimeout(() => botReply(text.toLowerCase()), 600);
}

function botReply(msg) {
    let reply = "Maaf, saya belum memahami pertanyaan Anda 🙏";

    if (msg.includes('halo') || msg.includes('hai')) {
        reply = "Halo 👋 Ada yang bisa kami bantu?";
    } 
    else if (msg.includes('lapor')) {
        reply = "Untuk membuat pengaduan, silakan klik menu <b>Buat Pengaduan</b>.";
    }
    else if (msg.includes('status')) {
        reply = "Silakan buka menu <b>Cek Status</b> dan masukkan kode tracking Anda.";
    }
    else if (msg.includes('kontak') || msg.includes('cs')) {
        reply = "📱 WA: 0812-3456-7890<br>✉️ layanan@cikpushub.id";
    }
    else if (msg.includes('jam')) {
        reply = "🕒 Jam layanan:<br>Senin–Jumat 08.00–16.00 WIB";
    }
    else if (msg.includes('terima')) {
        reply = "Sama-sama 😊 Senang bisa membantu!";
    }

    csMessages.innerHTML += `<div class="cs-bot">${reply}</div>`;
    csMessages.scrollTop = csMessages.scrollHeight;
}
</script>


@yield('scripts')
</body>
</html>
