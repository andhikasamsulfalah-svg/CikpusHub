@extends('layouts.app')

@section('title', 'Pengaduan Berhasil Dikirim')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>

                    <h3 class="fw-bold">Pengaduan Berhasil Dikirim!</h3>
                    <p class="text-muted mt-2">
                        Terima kasih! Pengaduan Anda telah tersimpan dalam sistem kami.
                    </p>

                    <div class="alert alert-info mt-4">
                        <p class="mb-1">Kode Tracking Anda:</p>
                        <h4 class="fw-bold">{{ $kode }}</h4>
                        <p class="mb-0">Gunakan kode ini untuk memantau status pengaduan Anda.</p>
                    </div>

                    <a href="{{ route('home') }}" class="btn btn-primary mt-4 px-4 py-2">
                        Kembali ke Beranda
                    </a>

                    <a href="{{ route('pengaduan.status') }}" class="btn btn-outline-secondary mt-2 px-4 py-2">
                        Cek Status Pengaduan
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
