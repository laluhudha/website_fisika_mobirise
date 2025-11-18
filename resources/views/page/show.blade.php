@extends('layouts.app')

@section('title', $page->title . ' - Fisika FMIPA Unram')
@section('meta_description', $page->meta_description ?? Str::limit(strip_tags($page->content), 155))
@section('meta_keywords', $page->meta_keywords ?? '')

@section('content')
<!-- Page Header -->
<section class="page-header py-5 bg-primary text-white">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-white">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Beranda</a></li>
                <li class="breadcrumb-item active">{{ $page->title }}</li>
            </ol>
        </nav>
        <h1 class="display-4">{{ $page->title }}</h1>
    </div>
</section>

<!-- Page Content -->
<section class="page-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="content">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
