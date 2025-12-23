@extends('admin.layout')

@section('title','Tambah User')

@section('content')
<h4 class="mb-3">Tambah User</h4>

<form action="{{ route('admin.user.store') }}" method="POST">
@csrf

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Role</label>
        <select name="role" class="form-select">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.pengaturan') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
