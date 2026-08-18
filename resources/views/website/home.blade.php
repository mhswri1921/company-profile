@extends('layouts.website')

@section('title', 'Beranda')

@section('content')

<style>
    :root {
        --cream: #FAF7F2;
        --cream-dark: #F2EDE4;
        --brown: #5C4633;
        --brown-light: #8B6F4E;
        --brown-dark: #3E2C1C;
        --olive: #556B2F;
        --olive-light: #6B8E23;
    }

    .bg-cream { background-color: var(--cream) !important; }
    .bg-cream-dark { background-color: var(--cream-dark) !important; }
    .bg-olive { background-color: var(--olive) !important; }
    .bg-brown-dark { background-color: var(--brown-dark) !important; }
    .text-cream { color: var(--cream) !important; }
    .text-olive { color: var(--olive) !important; }
    .text-brown { color: var(--brown) !important; }
    .text-brown-dark { color: var(--brown-dark) !important; }
    .text-brown-light { color: var(--brown-light) !important; }
    .border-brown { border-color: var(--brown) !important; }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }

    /* Animasi Scroll (Reveal) */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.215, 0.610, 0.355, 1.000);
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    .btn-olive {
        background-color: var(--olive); color: var(--cream); border: none;
        transition: all 0.3s ease-out; font-weight: 600; padding: 12px 24px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-olive:hover {
        background-color: var(--olive-light); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(85, 107, 47, 0.25);
    }
    .btn-olive:active { transform: scale(0.95); }

    .btn-outline-brown {
        border: 2px solid var(--brown); color: var(--brown); background: transparent;
        transition: all 0.3s ease-out; font-weight: 600; padding: 10px 24px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-outline-brown:hover {
        background-color: var(--brown); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(92, 70, 51, 0.25);
    }
    .btn-outline-brown:active { transform: scale(0.95); }

    .btn-brown-dark {
        background-color: var(--brown-dark); color: var(--cream); border: none;
        transition: all 0.3s ease-out; font-weight: 600; padding: 12px 24px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-brown-dark:hover {
        background-color: var(--olive); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(62, 44, 28, 0.25);
    }
    .btn-brown-dark:active { transform: scale(0.95); }

    .btn-cream {
        background-color: var(--cream); color: var(--brown-dark); border: none;
        transition: all 0.3s ease-out; font-weight: 700; padding: 16px 32px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 12px;
    }
    .btn-cream:hover {
        background-color: var(--cream-dark); color: var(--brown-dark); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(250, 247, 242, 0.3);
    }
    .btn-cream:active { transform: scale(0.95); }

    .hover-card {
        transition: all 0.5s ease;
    }
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .15) !important;
    }

    .img-zoom-container { overflow: hidden; }
    .img-zoom-container img { transition: transform 0.7s ease-out; }
    .img-zoom-container:hover img { transform: scale(1.1); }

    .hero-img {
        border-radius: 2rem;
        border: 1px solid rgba(92, 70, 51, 0.1);
        transition: all 0.5s ease;
    }
    .hero-img:hover {
        transform: translateY(-8px);
        box-shadow: 0 2rem 3rem rgba(0, 0, 0, 0.15) !important;
    }
    .hero-img img { transition: transform 0.7s ease-out; }
    .hero-img:hover img { transform: scale(1.1); }

    .gallery-item {
        position: relative; overflow: hidden; border-radius: 32px; cursor: pointer;
    }
    .gallery-item img {
        width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;
    }
    .gallery-item:hover img { transform: scale(1.1); }
    .gallery-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(62, 44, 28, 0.5); opacity: 0; transition: opacity 0.3s ease;
        display: flex; align-items: flex-end; padding: 24px; border-radius: 32px;
    }
    .gallery-item:hover .gallery-overlay { opacity: 1; }
    .gallery-content {
        transform: translateY(16px); transition: transform 0.3s ease;
    }
    .gallery-item:hover .gallery-content { transform: translateY(0); }

    .cta-pattern {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0; opacity: 0.1;
        background-image: radial-gradient(#FAF7F2 1px, transparent 1px); background-size: 20px 20px;
    }

    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    .text-link-hover { transition: all 0.3s ease; }
    .text-link-hover:hover {
        gap: 12px; color: var(--brown-dark) !important;
    }
</style>

<section class="position-relative bg-cream overflow-hidden py-5 py-lg-0">
    <div class="container">
        <div class="row align-items-center g-5 py-lg-5">
            <div class="col-lg-6 text-center text-lg-start reveal">
                <span class="badge rounded-pill mb-3" style="background-color: rgba(85, 107, 47, 0.1); color: var(--olive); padding: 8px 16px; font-size: 14px; font-weight: 600;">
                    ✨ Mitra IT Terpercaya Anda
                </span>
                <h1 class="fw-bold text-brown-dark mb-4" style="font-size: 2.5rem; line-height: 1.2;">
                    Solusi Digital & Website Profesional untuk Bisnis Anda
                </h1>
                <p class="text-brown-light mb-4" style="font-size: 18px; max-width: 500px; margin-left: auto; margin-right: auto;">
                    {{ \Illuminate\Support\Str::limit($company->about ?? 'Kami membantu UMKM, perusahaan, dan personal brand memiliki ruang digital yang terasa kredibel, cepat, dan benar-benar mencerminkan siapa Anda.', 150) }}
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ route('products.index') }}" class="btn-olive">
                        Lihat Layanan Kami <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-outline-brown">
                        Hubungi Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-6 position-relative reveal">
                <div class="hero-img shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=800&q=80" class="w-100" style="height: 500px; object-fit: cover;" alt="IT Solutions">
                </div>
                <div class="position-absolute animate-float bg-cream p-4 shadow-lg d-none d-md-flex align-items-center gap-3" style="bottom: -24px; left: -24px; border-radius: 1.5rem; border: 1px solid rgba(92, 70, 51, 0.1);">
                    <div class="d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(85, 107, 47, 0.1); color: var(--olive); border-radius: 12px;">
                        <i class="fas fa-star fs-5"></i>
                    </div>
                    <div>
                        <p class="fw-bold text-brown-dark mb-0" style="font-size: 18px;">4.9 Rating</p>
                        <p class="mb-0" style="font-size: 12px; color: var(--brown-light);">Kepuasan Klien</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-cream-dark">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 position-relative reveal">
                <div class="img-zoom-container shadow overflow-hidden" style="border-radius: 2rem; transition: all 0.5s ease;">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="w-100" style="height: 450px; object-fit: cover;" alt="Tentang Kami">
                </div>
                <div class="position-absolute animate-float bg-olive text-cream p-4 shadow-lg d-none d-md-block" style="bottom: -24px; right: -24px; border-radius: 1.5rem;">
                    <p class="fw-bold mb-0" style="font-size: 30px;">5+</p>
                    <p class="mb-0" style="font-size: 14px; opacity: 0.8;">Tahun Pengalaman</p>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Tentang Kami</span>
                <h2 class="fw-bold text-brown-dark mt-2 mb-4" style="font-size: 32px;">
                    {{ $company->company_name ?? 'PT Solusi Koneksi Anda' }}
                </h2>
                <p class="text-brown-light lh-lg mb-4">
                    {{ \Illuminate\Support\Str::limit($company->about ?? 'Kami Membantu Bisnis Berkembang DiDunia Digital Melalui Website Modern, Profesional dan Sesuai Kebutuhan.', 200) }}
                </p>
                <a href="{{ route('profile') }}" class="btn-brown-dark">
                    Selengkapnya Tentang Kami <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 reveal">
            <div>
                <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Layanan Unggulan</span>
                <h2 class="fw-bold text-brown-dark mt-2 mb-0" style="font-size: 32px;">Temukan Layanan IT Pilihan Anda</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-link text-brown fw-semibold text-decoration-none d-none d-md-inline-flex align-items-center gap-2 text-link-hover mt-3 mt-md-0">
                Lihat Semua Layanan <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-md-6 col-lg-4 reveal">
                <div class="card border-0 shadow-sm h-100 hover-card" style="border-radius: 2rem; overflow: hidden;">
                    <div class="position-relative img-zoom-container" style="height: 224px;">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://ui-avatars.com/api/?name=P&background=F2EDE4&color=5C4633&size=128' }}" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="{{ $product->name }}">
                        @if($product->status == 'Aktif')
                        <span class="badge bg-olive text-cream position-absolute" style="top: 16px; left: 16px; padding: 6px 12px; border-radius: 9999px;">Tersedia</span>
                        @endif
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <p class="card-text text-brown-light mb-1" style="font-size: 14px;">{{ $product->location ?? 'Indonesia' }}</p>
                        <h5 class="card-title fw-bold text-brown-dark mb-2">{{ $product->name }}</h5>
                        <p class="card-text text-brown-light line-clamp-2 mb-4 flex-grow-1" style="font-size: 14px;">{{ $product->description }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3" style="border-top: 1px solid rgba(92, 70, 51, 0.1);">
                            <div>
                                <p class="mb-0 text-brown-light" style="font-size: 12px;">Mulai dari</p>
                                <p class="fw-bold text-brown-dark mb-0">{{ $product->price ?? 'Hubungi Kami' }}</p>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-brown-dark" style="padding: 8px 16px; font-size: 14px;">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-brown-light py-5">
                <p>Belum ada layanan yang dipublikasikan saat ini.</p>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-4 d-md-none reveal">
            <a href="{{ route('products.index') }}" class="btn-outline-brown">
                Lihat Semua Layanan
            </a>
        </div>
    </div>
</section>

<section class="py-5 bg-cream-dark">
    <div class="container py-5">
        <div class="text-center mb-5 reveal">
            <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Informasi Terkini</span>
            <h2 class="fw-bold text-brown-dark mt-2 mb-0" style="font-size: 32px;">Artikel & Berita Terbaru</h2>
        </div>
        <div class="row g-4">
            @forelse($articles as $article)
            <div class="col-md-6 col-lg-4 reveal">
                <div class="card border-0 shadow-sm h-100 hover-card bg-cream" style="border-radius: 2rem; overflow: hidden;">
                    <div class="img-zoom-container" style="height: 192px;">
                        <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://ui-avatars.com/api/?name=A&background=F2EDE4&color=5C4633&size=128' }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $article->title }}">
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 text-brown-light mb-2" style="font-size: 12px;">
                            <i class="far fa-calendar-alt"></i>
                            <span>{{ optional($article->published_at)->format('d M Y') }}</span>
                        </div>
                        <h5 class="fw-bold text-brown-dark mb-3 line-clamp-2">{{ $article->title }}</h5>
                        <p class="text-brown-light line-clamp-3 mb-4 flex-grow-1" style="font-size: 14px;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                        </p>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-link text-olive fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 text-link-hover p-0 mt-auto">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-brown-light py-5">
                <p>Belum ada artikel yang dipublikasikan saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

@if($galleries->isNotEmpty())
<section class="py-5 bg-cream">
    <div class="container py-5">
        <div class="text-center mb-5 reveal">
            <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Dokumentasi</span>
            <h2 class="fw-bold text-brown-dark mt-2 mb-0" style="font-size: 32px;">Galeri Kegiatan Kami</h2>
        </div>
        <div class="row g-3">
            @foreach($galleries as $gallery)
            <div class="col-6 col-md-4 col-lg-3 reveal">
                <div class="gallery-item shadow-sm" style="aspect-ratio: 1/1;">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                    <div class="gallery-overlay">
                        <div class="gallery-content">
                            <p class="text-cream fw-semibold mb-0" style="font-size: 14px;">{{ $gallery->title }}</p>
                            <p class="text-cream mb-0" style="font-size: 12px; opacity: 0.7;">{{ optional($gallery->activity_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-5 bg-olive position-relative overflow-hidden text-center">
    <div class="cta-pattern"></div>
    <div class="container position-relative py-5 reveal" style="z-index: 2;">
        <h2 class="fw-bold text-cream mb-4" style="font-size: 40px;">Siap Meningkatkan Bisnis Anda Secara Digital?</h2>
        <p class="text-cream mx-auto mb-5" style="font-size: 18px; max-width: 600px; opacity: 0.8;">
            Tim kami siap membantu Anda menemukan solusi IT terbaik sesuai kebutuhan dan budget. Hubungi kami sekarang untuk konsultasi gratis!
        </p>
        <a href="{{ route('contact') }}" class="btn-cream">
            Hubungi Kami Sekarang <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Script untuk Animasi Scroll (Reveal on Scroll)
    document.addEventListener('DOMContentLoaded', function() {
        const reveals = document.querySelectorAll('.reveal');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target); // Berhenti mengamati setelah muncul agar tidak berulang
                }
            });
        }, {
            threshold: 0.1 // Muncul saat 10% elemen terlihat di layar
        });

        reveals.forEach(reveal => {
            observer.observe(reveal);
        });
    });
</script>
@endpush