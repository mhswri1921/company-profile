@extends('layouts.website')

@section('title', 'Galeri Kegiatan')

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
    .text-cream { color: var(--cream) !important; }
    .text-olive { color: var(--olive) !important; }
    .text-brown-dark { color: var(--brown-dark) !important; }
    .text-brown-light { color: var(--brown-light) !important; }

    /* Animasi Scroll Bertahap */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.215, 0.610, 0.355, 1.000);
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* Kartu Galeri */
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 32px;
        padding-top: 100%; /* Rasio 1:1 */
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        border: 1px solid rgba(92, 70, 51, 0.05);
        transition: all 0.5s ease;
    }
    .gallery-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04) !important;
    }
    .gallery-item img {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.7s ease-out;
    }
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    .gallery-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(transparent, rgba(62, 44, 28, 0.95));
        color: white;
        padding: 24px;
        opacity: 0;
        transition: opacity 0.3s ease;
        border-bottom-left-radius: 32px;
        border-bottom-right-radius: 32px;
    }
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
    .gallery-content {
        transform: translateY(20px);
        transition: transform 0.4s ease;
    }
    .gallery-item:hover .gallery-content {
        transform: translateY(0);
    }
    
    /* Styling Pagination */
    .pagination .page-link {
        border: none;
        color: var(--brown);
        margin: 0 5px;
        border-radius: 50% !important;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    .pagination .page-item.active .page-link {
        background-color: var(--olive);
        color: var(--cream);
        box-shadow: 0 4px 6px -1px rgba(85, 107, 47, 0.3);
    }
    .pagination .page-link:hover {
        background-color: var(--cream-dark);
        color: var(--olive);
    }
</style>

<section class="bg-cream-dark py-5 reveal">
    <div class="container text-center py-4 py-lg-5">
        <span class="badge rounded-pill mb-3" style="background-color: rgba(85, 107, 47, 0.1); color: var(--olive); padding: 8px 16px; font-size: 14px; font-weight: 600;">
            Dokumentasi
        </span>
        <h1 class="fw-bold text-brown-dark mb-3" style="font-size: 2.5rem;">
            Galeri Kegiatan
        </h1>
        <p class="text-brown-light mt-3" style="font-size: 18px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Berbagai momen dan dokumentasi kegiatan perusahaan kami.
        </p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            @forelse($galleries as $gallery)
            <div class="col-12 col-sm-6 col-lg-4 reveal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                    <div class="gallery-overlay">
                        <div class="gallery-content">
                            <small class="text-cream d-block mb-2" style="opacity: 0.8;">
                                <i class="far fa-calendar-alt me-1"></i> {{ optional($gallery->activity_date)->format('d M Y') }}
                            </small>
                            <h6 class="fw-bold text-cream mb-0" style="font-size: 16px;">{{ $gallery->title }}</h6>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-brown-light py-5">
                <i class="fas fa-images mb-3 d-block" style="font-size: 48px; opacity: 0.5;"></i>
                <p style="font-size: 18px;">Belum ada dokumentasi yang ditampilkan.</p>
            </div>
            @endforelse
        </div>

        @if($galleries->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $galleries->links() }}
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reveals = document.querySelectorAll('.reveal');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Tambahkan delay bertahap agar kartu muncul satu per satu
                    setTimeout(() => {
                        entry.target.classList.add('active');
                    }, index * 100); 
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        reveals.forEach(reveal => {
            observer.observe(reveal);
        });
    });
</script>
@endpush