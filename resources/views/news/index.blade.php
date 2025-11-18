@extends('layouts.app')

@section('title', 'Berita - Fisika FMIPA Unram')

@section('content')
<!-- Page Header -->
<section class="page-header py-5 bg-primary text-white">
    <div class="container">
        <h1 class="display-4">Berita & Pengumuman</h1>
        <p class="lead">Informasi terkini seputar Program Studi Fisika FMIPA Unram</p>
    </div>
</section>

<!-- News List -->
<section class="news-list py-5">
    <div class="container">
        <div class="row">
            <!-- Filters -->
            <div class="col-md-12 mb-4">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('news.index') }}" class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    @foreach($categories as $cat)
                        @if($cat)
                        <a href="{{ route('news.index', ['category' => $cat]) }}"
                           class="btn {{ request('category') == $cat ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $cat }}
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- News Items -->
            @forelse($news as $item)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($item->featured_image)
                    <img src="{{ Storage::url($item->featured_image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 220px; object-fit: cover;">
                    @else
                    <div class="bg-secondary" style="height: 220px;"></div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">{{ $item->category }}</span>
                            <small class="text-muted">{{ $item->published_at->format('d M Y') }}</small>
                        </div>
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($item->excerpt, 120) }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('news.show', $item->slug) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Tidak ada berita yang ditemukan.
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($news->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $news->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
