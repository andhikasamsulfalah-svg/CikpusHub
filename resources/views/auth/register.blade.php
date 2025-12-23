<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LayananKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome@6.0.0/css/all.min.css" rel="stylesheet">
    <style>
            /* Background gambar untuk body */
            body {
                background-image: url("{{ asset('images/backgrounds/body-bg.jpg') }}");
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                min-height: 100vh;
                font-family: 'Display', Arial, sans-serif;
            }
            
                /* Hero Section tanpa overlay biru */
            .hero-section {
                background-image: url("{{ asset('images/backgrounds/hero-bg.jpg') }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                height: 100vh; /* biar pas ukuran laptop */
                display: flex;
                align-items: center;
                padding: 0 0 60px;
                color: white;
                position: relative;
            }

            /* Background halaman login (gradient biru) */
            .login-section {
                min-height: 100vh;
                display: flex;
                align-items: center;
            }

        .register-section {
            background: 
            url("{{ asset('images/backgrounds/login-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .brand-text {
            font-weight: 700;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .password-strength {
            height: 5px;
            border-radius: 5px;
            margin-top: 5px;
            transition: all 0.3s ease;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }
    </style>
</head>
<body>
    <section class="register-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card register-card">
                        <div class="card-body p-5">

                            <div class="text-center mb-4">
                                <img src="{{ asset('images/logo.png') }}" alt="LayananKita" class="mb-3" style="height: 50px;">
                                <h2 class="brand-text">Daftar Akun</h2>
                                <p class="text-muted">Buat akun baru untuk mengakses sistem</p>
                            </div>

                            <!-- FIX: route register.post -->
                            <form id="registerForm" action="{{ route('register.post') }}" method="POST">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required placeholder="contoh@email.com">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="telepon" class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="telepon" name="telepon" required placeholder="08xxxxxxxxxx">
                                </div>
                                   
                                <div class="mb-3">
    <label for="alamat" class="form-label fw-semibold">
        Alamat <span class="text-danger">*</span>
    </label>
    <textarea
        class="form-control"
        id="alamat"
        name="alamat"
        rows="3"
        required
        placeholder="Masukkan alamat lengkap"
    ></textarea>
</div>

                                <!-- HIDDEN ROLE FIX: khusus masyarakat -->
                                <input type="hidden" name="role" value="masyarakat">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password" name="password" required placeholder="Minimal 8 karakter">
                                        <div class="password-strength" id="passwordStrength"></div>
                                        <small class="form-text text-muted">Kekuatan password: <span id="passwordText">Lemah</span></small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                                    </div>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="agree_terms" required>
                                    <label class="form-check-label" for="agree_terms">
                                        Saya menyetujui <a href="#" class="text-decoration-none">Syarat & Ketentuan</a> dan <a href="#" class="text-decoration-none">Kebijakan Privasi</a>
                                    </label>
                                </div>

                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg py-2">
                                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                    </button>
                                </div>

                                <div class="text-center">
                                    <p class="mb-0">Sudah punya akun? 
                                        <!-- FIX: route login -->
                                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login di sini</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength logic
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('passwordText');
            let strength = 0;
            let color = '#dc3545';
            let text = 'Lemah';
            
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            if (strength <= 50) {
                color = '#dc3545';
                text = 'Lemah';
            } else if (strength <= 75) {
                color = '#ffc107';
                text = 'Sedang';
            } else {
                color = '#28a745';
                text = 'Kuat';
            }
            
            strengthBar.style.width = strength + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        });
    </script>
</body>
</html>
