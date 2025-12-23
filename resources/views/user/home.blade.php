@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- ALERT --}}
            @if(session('success'))
    <div class="alert alert-success mt-5">
        {{ session('success') }}
    </div>
@endif


            {{-- CARD --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h4 class="mb-4 fw-bold">
                        <i class="fas fa-user-circle me-2 text-primary"></i>
                        Profil Saya
                    </h4>

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- FOTO PROFIL --}}
                            <div class="col-md-4 text-center mb-4">
                                <img
                                    src="{{ $user->foto ? asset('storage/profile/'.$user->foto) : asset('images/default-user.png') }}"
                                    class="rounded-circle shadow"
                                    width="150"
                                    height="150"
                                    style="object-fit: cover;"
                                >

                                <div class="mt-3">
                                    <input type="file" name="foto" class="form-control form-control-sm">
                                    <small class="text-muted">Format JPG / PNG, max 2MB</small>
                                </div>
                            </div>

                            {{-- DATA PROFIL --}}
                            <div class="col-md-8">

                                <h6 class="fw-semibold mb-3 text-secondary">
                                    Informasi Profil
                                </h6>

                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                           value="{{ $user->nama_lengkap }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ $user->email }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">No Telepon</label>
                                    <input type="text" name="telepon" class="form-control"
                                           value="{{ $user->telepon }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="alamat" rows="3" class="form-control"
                                              required>{{ $user->alamat }}</textarea>
                                </div>

                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- PASSWORD --}}
                        <h6 class="fw-semibold mb-3 text-secondary">
                            Keamanan Akun
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control"
                                       placeholder="Kosongkan jika tidak diganti">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                       placeholder="Ulangi password">
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <div class="text-end mt-4">
                            <button class="btn btn-primary px-4 py-2">
                                <i class="fas fa-save me-2"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
