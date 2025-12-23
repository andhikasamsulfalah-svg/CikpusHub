@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">

    <h3 class="mb-4">Profil Saya</h3>

    <div class="card">
        <div class="card-body">

            <p><strong>Nama:</strong> {{ $user->nama_lengkap }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Telepon:</strong> {{ $user->telepon }}</p>
            <p><strong>Alamat:</strong> {{ $user->alamat }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>

        </div>
    </div>

</div>
@endsection
