@extends('admin.layout')

@section('title','Edit User')

@section('content')
<h4 class="mb-3">Edit User</h4>

<form action="{{ route('admin.user.update', $user->id) }}" method="POST">
@csrf
@method('PUT')

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
               value="{{ $user->nama_lengkap }}"
               class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email"
               value="{{ $user->email }}"
               class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Role</label>
        <select name="role" class="form-select">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
        </select>
    </div>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('admin.pengaturan') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
