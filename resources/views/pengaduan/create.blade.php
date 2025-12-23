@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Pengaduan Masyarakat</h4>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali inputan Anda:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- OPSI ANONIM -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="anonimCheck" name="anonim" value="1">
                            <label class="form-check-label fw-bold text-danger" for="anonimCheck">
                                Laporkan sebagai anonim (identitas disamarkan)
                            </label>
                        </div>

                        <!-- Nama Pelapor -->
                        <div class="mb-3">
                            <label class="form-label">Nama Pelapor</label>
                            <input
                                type="text"
                                name="nama_pelapor"
                                class="form-control"
                                placeholder="Masukkan nama lengkap..."
                                value="{{ old('nama_pelapor') }}"
                                required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Aktif</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="example@email.com"
                                value="{{ old('email') }}"
                                required>
                        </div>

                        <!-- Telepon -->
                        <div class="mb-3">
                            <label class="form-label">No. Telepon (Opsional)</label>
                            <input
                                type="text"
                                name="telepon"
                                class="form-control"
                                placeholder="08xxxxxxxxxx"
                                value="{{ old('telepon') }}">
                        </div>

                        <!-- Judul Pengaduan -->
                        <div class="mb-3">
                            <label class="form-label">Judul Pengaduan</label>
                            <input
                                type="text"
                                name="judul_pengaduan"
                                class="form-control"
                                placeholder="Tuliskan judul pengaduan..."
                                value="{{ old('judul_pengaduan') }}"
                                required>
                        </div>

                        <!-- Isi Pengaduan -->
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Pengaduan</label>
                            <textarea
                                name="isi_pengaduan"
                                class="form-control"
                                rows="5"
                                placeholder="Deskripsikan pengaduan Anda..."
                                required>{{ old('isi_pengaduan') }}</textarea>
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Infrastruktur" {{ old('kategori') == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                                <option value="Lingkungan"   {{ old('kategori') == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                                <option value="Pelayanan"    {{ old('kategori') == 'Pelayanan' ? 'selected' : '' }}>Pelayanan Publik</option>
                                <option value="Keamanan"     {{ old('kategori') == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                                <option value="Lainnya"      {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <!-- Alamat Kejadian -->
                        <div class="mb-3">
                            <label class="form-label">Alamat Kejadian</label>
                            <select name="alamat" class="form-select" required>
                                <option value="">-- Alamat Kejadian --</option>
                                <option value="Cicau"        {{ old('alamat') == 'Cicau' ? 'selected' : '' }}>Desa Cicau</option>
                                <option value="Hegarmukti"   {{ old('alamat') == 'Hegarmukti' ? 'selected' : '' }}>Desa Hegarmukti</option>
                                <option value="Jayamukti"    {{ old('alamat') == 'Jayamukti' ? 'selected' : '' }}>Desa Jayamukti</option>
                                <option value="Pasirpanji"   {{ old('alamat') == 'Pasirpanji' ? 'selected' : '' }}>Desa Pasirpanji</option>
                                <option value="Pasirtanjung" {{ old('alamat') == 'Pasirtanjung' ? 'selected' : '' }}>Desa Pasirtanjung</option>
                                <option value="Sukamahi"     {{ old('alamat') == 'Sukamahi' ? 'selected' : '' }}>Desa Sukamahi</option>
                            </select>
                        </div>

                        <!-- Lokasi Detail -->
                        <div class="mb-3">
                            <label class="form-label">Lokasi Kejadian</label>
                            <input
                                type="text"
                                name="lokasi"
                                class="form-control"
                                placeholder="Contoh: Jl. Merdeka No. 45, depan pasar..."
                                value="{{ old('lokasi') }}"
                                required>
                        </div>

                        <!-- Upload Bukti -->
                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Foto (Opsional)</label>
                            <input type="file" name="bukti_foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format: jpg, jpeg, png | Max: 4MB</small>
                        </div>

                        <!-- Submit -->
                        <div class="d-grid mt-4">
                            <button class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pengaduan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Jika anonim dicentang → set nama & email dummy
    document.getElementById('anonimCheck').addEventListener('change', function () {
        const isAnonim = this.checked;

        const nama    = document.querySelector('input[name="nama_pelapor"]');
        const email   = document.querySelector('input[name="email"]');
        const telepon = document.querySelector('input[name="telepon"]');

        if (isAnonim) {
            nama.value    = "Anonim";
            email.value   = "anonim@example.com";
            telepon.value = "08xxxxxxxx";
        } else {
            nama.value    = "";
            email.value   = "";
            telepon.value = "";
        }
    });

    // Responsif sidebar (kalau dipakai layout admin)
    const sidebarToggle = document.getElementById('sidebarCollapse');
    const sidebar       = document.getElementById('sidebar');
    const content       = document.getElementById('content');

    if (sidebarToggle && sidebar && content) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            content.classList.toggle('sidebar-open');
        });
    }
</script>

@endsection
