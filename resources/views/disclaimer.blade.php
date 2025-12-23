@extends('layouts.app')
@section('title','Disclaimer')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- CARD PUTIH --}}
            <div class="bg-white shadow rounded-4 p-5">

                <h2 class="mb-4 fw-bold text-center">Disclaimer</h2>

                <p>
                    Informasi dan laporan yang disampaikan melalui CikpusHub
                    merupakan tanggung jawab penuh pengguna.
                </p>

                <h5 class="mt-4 fw-semibold">1. Kebenaran Informasi</h5>
                <p>
                    Pengelola tidak bertanggung jawab atas kebenaran,
                    kelengkapan, dan keakuratan data atau laporan yang
                    disampaikan oleh pengguna.
                </p>

                <h5 class="mt-4 fw-semibold">2. Tanggung Jawab Pengguna</h5>
                <p>
                    Setiap pengguna bertanggung jawab atas isi laporan,
                    dokumen pendukung, serta konsekuensi hukum yang
                    mungkin timbul akibat laporan yang disampaikan.
                </p>

                <h5 class="mt-4 fw-semibold">3. Gangguan Sistem</h5>
                <p>
                    CikpusHub tidak menjamin sistem akan selalu berjalan
                    tanpa gangguan, keterlambatan, atau kesalahan teknis.
                </p>

                <h5 class="mt-4 fw-semibold">4. Perubahan Layanan</h5>
                <p>
                    Pengelola berhak untuk mengubah, menghentikan,
                    atau memperbarui layanan tanpa pemberitahuan sebelumnya.
                </p>

                <h5 class="mt-4 fw-semibold">5. Hukum yang Berlaku</h5>
                <p>
                    Disclaimer ini diatur dan ditafsirkan berdasarkan
                    hukum yang berlaku di wilayah Republik Indonesia.
                </p>

                <p class="mt-5 text-muted small text-center">
                    Dengan menggunakan CikpusHub, pengguna dianggap
                    telah memahami dan menyetujui disclaimer ini.
                </p>

            </div>

        </div>
    </div>
</div>
@endsection
