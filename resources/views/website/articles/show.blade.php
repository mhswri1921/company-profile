@extends('layouts.website')

@section('title', $article->title)

@section('content')

<style>
    .article-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #5C4633;
    }
    .article-content p {
        white-space: pre-wrap;
        margin-bottom: 1rem;
    }
</style>

<section class="bg-cream-dark py-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-brown-light text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('articles.index') }}" class="text-brown-light text-decoration-none">Artikel</a></li>
                <li class="breadcrumb-item active text-brown fw-bold text-truncate" style="max-width: 200px;" aria-current="page">{{ $article->title }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container" style="max-width: 800px;">
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center align-items-center gap-3 text-muted small mb-3">
                <span><i class="far fa-calendar-alt me-1"></i> {{ optional($article->published_at)->format('d F Y') }}</span>
                <span>•</span>
                <span><i class="far fa-user me-1"></i> {{ $article->author }}</span>
            </div>
            <h1 class="fw-bold text-brown-dark mb-4">{{ $article->title }}</h1>
        </div>

        <div class="rounded-4 overflow-hidden shadow-sm mb-5">
            <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://ui-avatars.com/api/?name=A&background=F2EDE4&color=5C4633&size=512' }}" class="img-fluid w-100" style="height: 400px; object-fit: cover;" alt="{{ $article->title }}">
        </div>

        <div class="article-content">
            {{ $article->content }}
        </div>

        <div class="mt-5 pt-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-brown">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Artikel
            </a>
            <a href="{{ route('contact') }}" class="btn btn-olive">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

@endsection