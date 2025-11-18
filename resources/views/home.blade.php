@extends('layouts.app')

@section('title', 'Beranda - Fisika FMIPA Unram')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Selamat Datang di Program Studi Fisika</h1>
                <p class="lead">Fakultas Matematika dan Ilmu Pengetahuan Alam<br>Universitas Mataram</p>
                <a href="{{ route('page.show', 'tentang-kami') }}" class="btn btn-light btn-lg mt-3">Selengkapnya</a>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/images/hero-image.jpg') }}" alt="Fisika UNRAM" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Featured News Section -->
@if($featuredNews->count() > 0)
<section class="featured-news py-5">
    <div class="container">
        <h2 class="text-center mb-5">Berita Utama</h2>
        <div class="row">
            @foreach($featuredNews as $news)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($news->featured_image)
                    <img src="{{ Storage::url($news->featured_image) }}" class="card-img-top" alt="{{ $news->title }}">
                    @else
                    <img src="{{ asset('assets/images/default-news.jpg') }}" class="card-img-top" alt="{{ $news->title }}">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $news->category }}</span>
                        <h5 class="card-title">{{ $news->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($news->excerpt, 100) }}</p>
                        <p class="text-muted small">
                            <i class="bi bi-calendar"></i> {{ $news->published_at->format('d M Y') }}
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('news.show', $news->slug) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest News Section -->
@if($latestNews->count() > 0)
<section class="latest-news py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Berita Terbaru</h2>
            <a href="{{ route('news.index') }}" class="btn btn-outline-primary">Lihat Semua Berita</a>
        </div>
        <div class="row">
            @foreach($latestNews as $news)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($news->featured_image)
                    <img src="{{ Storage::url($news->featured_image) }}" class="card-img-top" alt="{{ $news->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $news->category }}</span>
                        <h6 class="card-title">{{ Str::limit($news->title, 60) }}</h6>
                        <p class="card-text small text-muted">{{ Str::limit($news->excerpt, 80) }}</p>
                        <p class="text-muted small">{{ $news->published_at->format('d M Y') }}</p>
                        <a href="{{ route('news.show', $news->slug) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- About Section -->
<section class="about-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h2>Tentang Program Studi</h2>
                <p class="lead">Program Studi Fisika FMIPA Universitas Mataram merupakan salah satu program studi yang memiliki komitmen tinggi dalam menghasilkan lulusan yang berkualitas di bidang fisika.</p>
                <p>Kami menyediakan pendidikan fisika yang berkualitas dengan didukung oleh tenaga pengajar yang kompeten dan fasilitas laboratorium yang memadai.</p>
                <a href="{{ route('page.show', 'visi-misi') }}" class="btn btn-primary">Visi & Misi</a>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/images/about.jpg') }}" alt="About" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <h2 class="display-4 fw-bold">500+</h2>
                <p>Mahasiswa Aktif</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 fw-bold">25+</h2>
                <p>Dosen</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 fw-bold">10+</h2>
                <p>Laboratorium</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 fw-bold">100+</h2>
                <p>Publikasi Ilmiah</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
@if($galleries->count() > 0)
<section class="gallery-section py-5">
    <div class="container">
        <h2 class="text-center mb-5">Galeri Kegiatan</h2>
        <div class="row">
            @foreach($galleries->take(6) as $gallery)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ Storage::url($gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">{{ $gallery->title }}</h6>
                        @if($gallery->description)
                        <p class="card-text small text-muted">{{ Str::limit($gallery->description, 80) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
