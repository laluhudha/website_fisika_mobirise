@extends('layouts.app')

@section('title', $news->title . ' - Fisika FMIPA Unram')
@section('meta_description', $news->excerpt ?? Str::limit(strip_tags($news->content), 155))

@section('content')
<!-- News Header -->
<section class="news-header py-5 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Berita</a></li>
                <li class="breadcrumb-item active">{{ $news->title }}</li>
            </ol>
        </nav>

        <span class="badge bg-primary mb-2">{{ $news->category }}</span>
        <h1 class="display-5 mb-3">{{ $news->title }}</h1>
        <p class="text-muted">
            <i class="bi bi-calendar"></i> {{ $news->published_at->format('d F Y') }}
        </p>
    </div>
</section>

<!-- News Content -->
<section class="news-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($news->featured_image)
                <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}" class="img-fluid rounded mb-4 w-100">
                @endif

                <div class="content">
                    {!! $news->content !!}
                </div>

                <!-- Share Buttons -->
                <div class="mt-5 pt-4 border-top">
                    <h5 class="mb-3">Bagikan:</h5>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.show', $news->slug)) }}"
                           target="_blank" class="btn btn-primary btn-sm">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('news.show', $news->slug)) }}&text={{ urlencode($news->title) }}"
                           target="_blank" class="btn btn-info btn-sm text-white">
                            <i class="bi bi-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . route('news.show', $news->slug)) }}"
                           target="_blank" class="btn btn-success btn-sm">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                @if($relatedNews->count() > 0)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Berita Terkait</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($relatedNews as $related)
                        <a href="{{ route('news.show', $related->slug) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ Str::limit($related->title, 60) }}</h6>
                            </div>
                            <small class="text-muted">{{ $related->published_at->format('d M Y') }}</small>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Kategori</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('news.index', ['category' => 'Pengumuman']) }}" class="btn btn-outline-primary btn-sm">Pengumuman</a>
                            <a href="{{ route('news.index', ['category' => 'Berita']) }}" class="btn btn-outline-primary btn-sm">Berita</a>
                            <a href="{{ route('news.index', ['category' => 'Kegiatan']) }}" class="btn btn-outline-primary btn-sm">Kegiatan</a>
                            <a href="{{ route('news.index', ['category' => 'Prestasi']) }}" class="btn btn-outline-primary btn-sm">Prestasi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
