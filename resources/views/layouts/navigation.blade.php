<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">

        <a class="navbar-brand" href="/">
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/logocp.png') }}" alt="CikpusHub" class="logo-img">
                <span class="brand-text">CikpusHub</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        <i class="fas fa-info-circle me-1"></i>Tentang
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pengaduan/create') ? 'active' : '' }}" href="/pengaduan/create">
                            <i class="fas fa-edit me-1"></i>Buat Pengaduan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pengaduan/status') ? 'active' : '' }}" href="/pengaduan/status">
                            <i class="fas fa-search me-1"></i>Cek Status
                        </a>
                    </li>
                @endauth

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="fas fa-phone me-1"></i>Kontak
                    </a>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary btn-sm ms-2 px-3" href="/login">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                @endguest

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                                <i class="fas fa-user-shield me-1"></i>Dashboard Admin
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'user')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('user/home') ? 'active' : '' }}" href="/user/home">
                                <i class="fas fa-user me-1"></i>Profil
                            </a>
                        </li>
                    @endif

                    <li class="nav-item ms-2">
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-3">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>
