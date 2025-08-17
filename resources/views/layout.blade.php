<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KasirApp')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #0d6efd !important;
        }

        .navbar-nav .nav-link {
            color: #495057;
            margin-left: 15px;
            position: relative;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #0d6efd;
            bottom: 0;
            left: 0;
            transition: width 0.3s;
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 100%;
        }

        .navbar-nav .nav-link.active {
            color: #0d6efd !important;
            font-weight: 600;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        .page-content {
            padding: 30px 20px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <h3 style="color: #0d6efd;"><b>SUB'S STORE</b></h3>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarKasir"
                aria-controls="navbarKasir" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarKasir">
                @if (!Auth::check())
                    <script>
                        window.location.href = "/login";
                    </script>
                @endif

                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('layout') ? 'active' : '' }}"
                            href="{{ url('layout') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('transaksi') ? 'active' : '' }}"
                            href="{{ url('transaksi') }}">Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('produk') ? 'active' : '' }}" href="{{ url('produk') }}">Data
                            Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('laporan') ? 'active' : '' }}"
                            href="{{ url('laporan') }}">Laporan</a>
                    </li>

                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('petugas') ? 'active' : '' }}"
                                href="{{ url('petugas') }}">Petugas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('admin') ? 'active' : '' }}"
                                href="{{ url('admin') }}">Admin</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('profile') ? 'active' : '' }}" href="{{ url('profile') }}">
                            Profil
                        </a>
                    </li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm ms-3">Logout</button>
                    </form>
                </ul>
            </div>
        </div>
    </nav>


    <!-- CONTENT -->
    <div class="page-content container">
        @if (request()->is('layout'))
            <!-- Mengecek apakah halaman yang dibuka adalah beranda -->
            <center>
                <h1>Hi Selamat datang di<br>SUB'S STORE COMMUNITY</h1>
        @endif

        @yield('content')
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Untuk aktif menu manual -->
    <script>
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    @stack('scripts')

</body>
@if (!Auth::check())
    <script>
        window.location.href = "/login";
    </script>
@endif

</html>
