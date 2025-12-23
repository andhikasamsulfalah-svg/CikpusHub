@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page_title','Dashboard')
@section('breadcrumb','Dashboard')


@section('content')

<!-- Statistics Cards -->
<div class="row">
    <!-- TOTAL -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pengaduan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PENDING -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Belum Diproses
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pending }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PROSES -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Dalam Proses
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $proses }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cogs fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SELESAI -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Selesai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $selesai }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Recent Activity -->
<div class="row">
    <!-- Chart Column -->
    <div class="col-xl-8 col-lg-7">
        <div class="card card-custom mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Pengaduan Bulan Ini</h6>
            </div>
            <div class="card-body">

                @if($total > 0)
                    <div class="d-flex justify-content-center" style="height:300px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 300px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-chart-bar fa-3x mb-3"></i>
                            <p>Chart akan ditampilkan di sini</p>
                            <small>Belum ada data untuk ditampilkan</small>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-xl-4 col-lg-5">
        <div class="card card-custom mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    @forelse ($recent as $item)
                        <div class="activity-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary text-white rounded-circle p-2 me-3">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $item->judul_pengaduan }}</h6>
                                    <p class="text-muted mb-0">{{ $item->nama_pelapor }}</p>
                                    <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pengaduan Table -->
<div class="card card-custom">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Pengaduan Terbaru</h6>

        <div class="dropdown">
            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Semua</a></li>
                <li><a class="dropdown-item" href="#">Belum Diproses</a></li>
                <li><a class="dropdown-item" href="#">Dalam Proses</a></li>
                <li><a class="dropdown-item" href="#">Selesai</a></li>
            </ul>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Judul Pengaduan</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recent as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at->format('Y-m-d') }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->judul_pengaduan }}</td>
                            <td>{{ ucfirst($item->kategori) }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>
                                @if($item->status == 'belum_ditangani')
                                    <span class="badge bg-warning">Belum Diproses</span>
                                @elseif($item->status == 'diproses')
                                    <span class="badge bg-info">Dalam Proses</span>
                                @elseif($item->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pengaduan.show', $item->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada pengaduan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('admin.pengaduan.index') }}"
               class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i>Lihat Semua Pengaduan
            </a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@if($total > 0)
    const statusLabels = @json($chartStatus['labels']);
    const statusValues = @json($chartStatus['data']);

    const ctx = document.getElementById('statusChart').getContext('2d');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: statusLabels,
            datasets: [{
                label: 'Status Pengaduan',
                data: statusValues,
                backgroundColor: ['#f59e0b', '#3b82f6', '#10b981'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
@endif
</script>
@endsection
