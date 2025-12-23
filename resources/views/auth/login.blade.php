<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Set karakter dan aturan tampilan responsif -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul tab browser -->
    <title>Login - CikpusHub</title>

    <!-- Import Bootstrap 5 untuk styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import Font Awesome untuk ikon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Background gambar untuk body */
        body {
            background-image: url("{{ asset('images/backgrounds/bg cikpus.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            font-family: 'Display', Arial, sans-serif;
        }
        
            /* Hero Section tanpa overlay biru */
        .hero-section {
            background-image: url("{{ asset('images/backgrounds/bg cikpus.jpg') }}");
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

        /* Styling card login agar terlihat modern */
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        /* Efek gradient pada teks brand */
        .brand-text {
            font-weight: 700;
            background: linear-gradient(135deg, #b8b894 0%, #d6d6c2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body>
    <!-- AUTO-REDIRECT JIKA SUDAH LOGIN - TAMBAHKAN INI -->
    @if(auth()->check())
        <script>
            var userRole = "{{ auth()->user()->role }}";
            if (userRole === 'admin') {
                window.location.href = "/admin/dashboard";
            } else {
                window.location.href = "/pengaduan/buat";
            }
        </script>
    @endif

    <!-- Bagian halaman utama login -->
    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">

                <!-- Lebar card 5 kolom pada layar medium ke atas -->
                <div class="col-md-5">

                    <!-- Card utama login -->
                    <div class="card login-card">
                        <div class="card-body p-5">

                            <!-- Logo, judul aplikasi, dan deskripsi -->
                            <div class="text-center mb-4">
                                <img src="{{ asset('images/ceritanyalogo.png') }}" alt="CikpusHub" class="mb-3" style="height: 50px;">
                                <h2 class="brand-text">CikpusHub</h2>
                                <p class="text-muted">Masuk ke akun Anda</p>
                            </div>

                            <!-- ERROR MESSAGES - TAMBAHKAN INI -->
                            @if(session('error'))
                                <div class="alert alert-danger mb-4" style="border-radius: 10px; border-left: 4px solid #dc3545;">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success mb-4" style="border-radius: 10px; border-left: 4px solid #28a745;">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- FORM LOGIN -->
                            <!-- Action diarahkan ke route /login -->
                            <form action="/login" method="POST">
                                @csrf

                                <!-- Input Email -->
                                <div class="mb-3">
                                    <label class="form-label">Alamat Email</label>
                                    <div class="input-group">
                                        <!-- Ikon email -->
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control" 
                                               placeholder="Masukkan email" 
                                               value="{{ old('email') }}" 
                                               required>
                                    </div>
                                </div>

                                <!-- Input Password -->
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <!-- Ikon password -->
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                    </div>
                                </div>

                                <!-- Checkbox Remember Me -->
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Ingat Saya</label>
                                </div>

                                <!-- Tombol Login -->
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg py-2">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login
                                    </button>
                                </div>

                                <!-- Link Lupa Password -->
                                <div class="text-center">
                                    <a href="#" class="text-decoration-none">Lupa Password?</a>
                                </div>
                            </form>

                            <!-- Garis pemisah -->
                            <hr class="my-4">

                            <!-- Link ke halaman register -->
                            <div class="text-center">
                                <p class="mb-0">Belum punya akun?
                                    <a href="/register" class="text-decoration-none fw-semibold">Daftar Sekarang</a>
                                </p>
                            </div>

                        </div>
                    </div>
                    <!-- END CARD -->

                </div>
            </div>
        </div>
    </section>

</body>
</html>