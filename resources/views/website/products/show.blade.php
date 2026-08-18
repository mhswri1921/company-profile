@extends('layouts.website')

@section('title', $product->name)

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
    .text-brown { color: var(--brown) !important; }
    .text-brown-dark { color: var(--brown-dark) !important; }
    .text-brown-light { color: var(--brown-light) !important; }
    .border-brown { border-color: var(--brown) !important; }

    /* Animasi Scroll */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.215, 0.610, 0.355, 1.000);
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* Tombol Kustom */
    .btn-olive {
        background-color: var(--olive); color: var(--cream); border: none;
        transition: all 0.3s ease-out; font-weight: 600; padding: 14px 24px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-olive:hover {
        background-color: var(--olive-light); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(85, 107, 47, 0.25);
    }
    .btn-olive:active { transform: scale(0.95); }

    .btn-outline-brown {
        border: 2px solid var(--brown); color: var(--brown); background: transparent;
        transition: all 0.3s ease-out; font-weight: 600; padding: 12px 24px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-outline-brown:hover {
        background-color: var(--brown); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(92, 70, 51, 0.25);
    }
    .btn-outline-brown:active { transform: scale(0.95); }

    /* Gambar & Kartu */
    .product-img-wrapper {
        position: relative;
        border-radius: 32px;
        overflow: hidden;
        border: 1px solid rgba(92, 70, 51, 0.1);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        transition: all 0.5s ease;
    }
    .product-img-wrapper:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15);
    }
    .product-img-wrapper img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        transition: transform 0.7s ease-out;
    }
    .product-img-wrapper:hover img {
        transform: scale(1.05);
    }

    .price-card {
        background-color: var(--cream-dark);
        border-radius: 24px;
        padding: 24px;
        border: 1px solid rgba(92, 70, 51, 0.1);
    }

    .badge-status {
        background-color: var(--olive);
        color: var(--cream);
        padding: 8px 16px;
        border-radius: 9999px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }

    .breadcrumb-custom a {
        color: var(--brown-light);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .breadcrumb-custom a:hover {
        color: var(--olive);
    }
</style>

<section class="bg-cream-dark py-4 border-bottom reveal">
    <div class="container">
        <nav class="breadcrumb-custom d-flex align-items-center gap-2" style="font-size: 14px;">
            <a href="{{ route('home') }}">Beranda</a>
            <span style="color: var(--brown-light);">/</span>
            <a href="{{ route('products.index') }}">Produk</a>
            <span style="color: var(--brown-light);">/</span>
            <span class="fw-medium text-brown-dark text-truncate" style="max-width: 200px;">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row g-5 align-items-start">
            
            <div class="col-lg-6 reveal">
                <div class="product-img-wrapper">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://ui-avatars.com/api/?name=P&background=F2EDE4&color=5C4633&size=512' }}" alt="{{ $product->name }}">
                    @if($product->status == 'Aktif')
                    <div class="position-absolute" style="top: 24px; left: 24px;">
                        <span class="badge-status">Tersedia</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6 reveal">
                <p class="text-olive fw-semibold text-uppercase mb-2" style="font-size: 14px; letter-spacing: 1px;">
                    {{ $product->location ?? 'Indonesia' }}
                </p>
                <h1 class="fw-bold text-brown-dark mb-4" style="font-size: 2.5rem; line-height: 1.2;">
                    {{ $product->name }}
                </h1>
                
                <div class="price-card mb-4">
                    <p class="text-brown-light mb-1" style="font-size: 14px;">Harga Mulai dari</p>
                    <p class="fw-bold text-brown-dark mb-0" style="font-size: 32px;">
                        {{ $product->price ?? 'Hubungi Kami' }}
                    </p>
                </div>

                <div class="mb-5">
                    <h3 class="fw-bold text-brown-dark mb-3" style="font-size: 20px;">Deskripsi Produk</h3>
                    <p class="text-brown-light lh-lg" style="font-size: 16px; white-space: pre-line;">
                        {{ $product->description }}
                    </p>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ route('contact') }}" class="btn-olive flex-grow-1">
                        Hubungi Kami <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-outline-brown flex-grow-1">
                        <i class="fas fa-arrow-left"></i> Lihat Produk Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reveals = document.querySelectorAll('.reveal');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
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