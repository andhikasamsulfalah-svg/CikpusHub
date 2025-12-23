@extends('admin.layout')

@section('title', 'Pengaturan - Data User')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Master User</h1>
    <a href="{{ route('admin.user.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-plus me-1"></i> Tambah User
</a>

</div>

<div class="card card-custom">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Role</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->nama_lengkap }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->telepon ?? '-' }}</td>

                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-primary">Admin</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>

                        <td>{{ $user->alamat ?? '-' }}</td>
<td>
    <a href="{{ route('admin.user.edit', $user->id) }}"
       class="btn btn-info btn-sm">
        <i class="fas fa-edit me-1"></i> Edit
    </a>

    @if($user->role !== 'admin')
        <form action="{{ route('admin.user.destroy', $user->id) }}"
      method="POST"
      class="d-inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus user ini?')">
        Hapus
    </button>
</form>
    @else
        <span class="badge bg-secondary">Protected</span>
    @endif
</td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada user terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
