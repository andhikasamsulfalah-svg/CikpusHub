@extends('admin.layout')

@section('title', 'Kelola Pengaduan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Pengaduan</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card card-custom">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pengaduan</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                        <th>Lokasi Detail</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduan as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($pengaduan->currentPage()-1)*$pengaduan->perPage() }}</td>
                        <td>{{ $item->created_at->format('Y-m-d') }}</td>
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->judul_pengaduan }}</td>
                        <td>{{ ucfirst($item->kategori) }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            @if($item->bukti_foto)
                                <a href="{{ asset('storage/bukti_pengaduan/'.$item->bukti_foto) }}" target="_blank">
                                    <img src="{{ asset('storage/bukti_pengaduan/'.$item->bukti_foto) }}"
                                         alt="Bukti foto"
                                         style="width:70px;height:70px;object-fit:cover;border-radius:4px;">
                                </a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'belum_ditangani')
                                <span class="badge bg-warning">Belum Diproses</span>
                            @elseif($item->status == 'diproses')
                                <span class="badge bg-info">Dalam Proses</span>
                            @elseif($item->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pengaduan.show', $item->id) }}" class="btn btn-sm btn-info mb-1">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>

                            <form action="{{ route('admin.pengaduan.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Belum ada pengaduan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $pengaduan->links() }}
        </div>
    </div>
</div>
@endsection
