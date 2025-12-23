<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin CikpusHub</title>

    {{-- Bootstrap & FontAwesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --sidebar-width: 260px;
        }

        body {
            background-color: #f4f6f9;
            font-size: 14px;
        }

        /* ================= SIDEBAR ================= */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, var(--primary), var(--primary-dark));
            color: #fff;
            transition: .3s;
            padding-top: 15px;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .sidebar-header span {
            font-size: 18px;
            font-weight: 700;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin-top: 15px;
        }

        .sidebar-menu a {
            color: rgba(255,255,255,.85);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: .3s;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a i {
            width: 22px;
            margin-right: 10px;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: rgba(255,255,255,.18);
            border-left: 4px solid #fff;
            color: #fff;
            font-weight: 600;
        }

        /* ================= CONTENT ================= */
        #content {
            margin-left: var(--sidebar-width);
            transition: .3s;
        }

        .navbar-custom {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        .page-header {
            padding: 20px 24px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }

        .page-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .breadcrumb {
            margin-bottom: 0;
            font-size: 13px;
        }

        /* ================= MOBILE ================= */
        @media(max-width: 991px){
            #sidebar {
                margin-left: -260px;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                margin-left: 0;
            }
            #content.sidebar-open {
                margin-left: 260px;
            }
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <img src="{{ asset('images/logocp.png') }}" height="34" class="me-2">
        <span>Admin Panel</span>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('admin.pengaduan.index') }}"
               class="{{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Kelola Pengaduan
            </a>
        </li>

        <li>
            <a href="{{ route('admin.laporan') }}"
               class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <i class="fas fa-file-pdf"></i> Laporan
            </a>
        </li>

        <li>
            <a href="{{ route('admin.pengaturan') }}"
               class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Pengaturan
            </a>
        </li>

        <li class="mt-3">
            <a href="{{ route('home') }}">
                <i class="fas fa-arrow-left"></i> Kembali ke Website
            </a>
        </li>
    </ul>
</nav>

{{-- CONTENT --}}
<div id="content">

    {{-- TOP NAV --}}
    <nav class="navbar navbar-custom px-3">
        <button id="sidebarCollapse" class="btn btn-primary btn-sm">
            <i class="fas fa-bars"></i>
        </button>

        <div class="ms-auto dropdown">
            <a class="dropdown-toggle text-decoration-none text-dark" data-bs-toggle="dropdown" href="#">
                <i class="fas fa-user-circle me-1"></i> Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
    <a class="dropdown-item" href="{{ route('admin.profile') }}">
        <i class="fas fa-user me-2"></i> Profile
    </a>
</li>

                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="/"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h4>@yield('page_title')</h4>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active">@yield('breadcrumb')</li>
            </ol>
        </nav>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="container-fluid py-4">
        @yield('content')
    </div>
</div>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarCollapse').onclick = function () {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('content').classList.toggle('sidebar-open');
    }
</script>

@yield('scripts')
</body>
</html>
