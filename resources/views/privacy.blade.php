@extends('layouts.app')
@section('title','Kebijakan Privasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- CARD PUTIH --}}
            <div class="bg-white shadow rounded-4 p-5">

                <h2 class="mb-4 fw-bold text-center">Kebijakan Privasi</h2>

                <p>
                    CikpusHub berkomitmen untuk melindungi dan menjaga kerahasiaan
                    data pribadi setiap pengguna yang mengakses dan menggunakan
                    layanan sistem pengaduan ini.
                </p>

                <h5 class="mt-4 fw-semibold">1. Informasi yang Dikumpulkan</h5>
                <p>
                    Kami dapat mengumpulkan informasi pribadi seperti nama lengkap,
                    alamat email, nomor telepon, alamat domisili, serta data pendukung
                    lainnya yang diperlukan dalam proses pengaduan.
                </p>

                <h5 class="mt-4 fw-semibold">2. Penggunaan Informasi</h5>
                <p>
                    Informasi yang dikumpulkan digunakan untuk:
                </p>
                <ul>
                    <li>Memproses dan menindaklanjuti pengaduan masyarakat</li>
                    <li>Keperluan komunikasi antara pengguna dan instansi terkait</li>
                    <li>Peningkatan kualitas layanan publik</li>
                </ul>

                <h5 class="mt-4 fw-semibold">3. Perlindungan Data</h5>
                <p>
                    CikpusHub menerapkan langkah-langkah keamanan teknis dan
                    administratif untuk melindungi data pengguna dari akses,
                    penggunaan, atau pengungkapan yang tidak sah.
                </p>

                <h5 class="mt-4 fw-semibold">4. Pembagian Informasi</h5>
                <p>
                    Data pribadi pengguna tidak akan dibagikan kepada pihak ketiga
                    tanpa persetujuan pengguna, kecuali diwajibkan oleh peraturan
                    perundang-undangan yang berlaku.
                </p>

                <h5 class="mt-4 fw-semibold">5. Hak Pengguna</h5>
                <p>
                    Pengguna berhak untuk mengakses, memperbarui, dan mengoreksi
                    informasi pribadi yang telah diberikan melalui halaman profil.
                </p>

                <h5 class="mt-4 fw-semibold">6. Perubahan Kebijakan</h5>
                <p>
                    Kebijakan privasi ini dapat diperbarui sewaktu-waktu.
                    Perubahan akan diinformasikan melalui halaman ini.
                </p>

                <p class="mt-5 text-muted small text-center">
                    Terakhir diperbarui: {{ date('d F Y') }}
                </p>

            </div>

        </div>
    </div>
</div>
@endsection
