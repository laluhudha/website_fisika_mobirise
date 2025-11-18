<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Program Studi Fisika FMIPA Universitas Mataram')">
    <meta name="keywords" content="@yield('meta_keywords', 'fisika, unram, universitas mataram, fmipa')">
    <title>@yield('title', 'Fisika FMIPA Unram')</title>

    <!-- Mobirise CSS - Ganti dengan CSS Mobirise Anda -->
    <link rel="stylesheet" href="{{ asset('assets/css/mobirise.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @stack('styles')
</head>
<body>

    <!-- Header / Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo-unram.png') }}" alt="Logo Fisika UNRAM" height="50">
                <span class="ms-2">Fisika FMIPA UNRAM</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown">
                            Profil
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('page.show', 'visi-misi') }}">Visi & Misi</a></li>
                            <li><a class="dropdown-item" href="{{ route('page.show', 'sejarah') }}">Sejarah</a></li>
                            <li><a class="dropdown-item" href="{{ route('page.show', 'struktur-organisasi') }}">Struktur Organisasi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('news.index') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page.show', 'dosen') }}">Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page.show', 'akademik') }}">Akademik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page.show', 'penelitian') }}">Penelitian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page.show', 'kontak') }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Program Studi Fisika</h5>
                    <p>Fakultas Matematika dan Ilmu Pengetahuan Alam<br>
                    Universitas Mataram</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak</h5>
                    <p>
                        Jl. Majapahit No. 62 Mataram<br>
                        Email: fisika@unram.ac.id<br>
                        Telp: (0370) 636126
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('news.index') }}" class="text-white">Berita</a></li>
                        <li><a href="{{ route('page.show', 'akademik') }}" class="text-white">Akademik</a></li>
                        <li><a href="{{ route('page.show', 'penelitian') }}" class="text-white">Penelitian</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} Program Studi Fisika FMIPA Universitas Mataram</p>
            </div>
        </div>
    </footer>

    <!-- Mobirise JS - Ganti dengan JS Mobirise Anda -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/mobirise.min.js') }}"></script>

    @stack('scripts')
</body>
</html>
