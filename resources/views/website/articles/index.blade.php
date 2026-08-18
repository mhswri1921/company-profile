@extends('layouts.website')

@section('title', 'Artikel & Informasi')

@section('content')

<style>
    .hover-card {
        transition: all 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .15) !important;
    }
    .img-zoom-container {
        overflow: hidden;
    }
    .img-zoom-container img {
        transition: transform 0.5s ease;
    }
    .img-zoom-container:hover img {
        transform: scale(1.1);
    }
</style>

<section class="bg-cream-dark py-5">
    <div class="container text-center py-4">
        <span class="badge bg-olive text-cream p-2 mb-3">Informasi Terkini</span>
        <h1 class="fw-bold text-brown-dark">Artikel & Berita</h1>
        <p class="text-brown-light mt-3">Temukan tips, panduan, dan informasi terbaru seputar dunia IT.</p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4">
        <div class="row g-4">
            @forelse($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-card overflow-hidden" style="border-radius: 16px;">
                    <div class="img-zoom-container" style="height: 220px;">
                        <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://ui-avatars.com/api/?name=A&background=F2EDE4&color=5C4633&size=128' }}" class="card-img-top h-100 w-100" style="object-fit: cover;" alt="{{ $article->title }}">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 text-muted small mb-3">
                            <i class="far fa-calendar-alt"></i>
                            <span>{{ optional($article->published_at)->format('d M Y') }}</span>
                            <span class="mx-1">•</span>
                            <i class="far fa-user"></i>
                            <span>{{ $article->author }}</span>
                        </div>
                        <h5 class="card-title text-brown-dark fw-bold">{{ \Illuminate\Support\Str::limit($article->title, 50) }}</h5>
                        <p class="card-text text-brown-light small flex-grow-1">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}</p>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-link text-olive text-decoration-none p-0 mt-3 fw-bold d-inline-flex align-items-center gap-2">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="fas fa-newspaper fs-1 mb-3 d-block opacity-50"></i>
                Belum ada artikel yang dipublikasikan.
            </div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>
    </div>
</section>

@endsection