@extends('layouts.website')

@section('title', 'Produk & Layanan')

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

    /* Tombol Kustom */
    .btn-brown-dark {
        background-color: var(--brown-dark); color: var(--cream); border: none;
        transition: all 0.3s ease-out; font-weight: 600; padding: 10px 20px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;
    }
    .btn-brown-dark:hover {
        background-color: var(--olive); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(62, 44, 28, 0.25);
    }
    .btn-brown-dark:active { transform: scale(0.95); }

    /* Kartu Produk */
    .product-card {
        background: white;
        border-radius: 32px;
        overflow: hidden;
        border: 1px solid rgba(92, 70, 51, 0.05);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: all 0.5s ease;
        height: 100%;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04) !important;
    }

    .product-img-wrapper {
        height: 240px;
        overflow: hidden;
        position: relative;
    }
    .product-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s ease-out;
    }
    .product-card:hover .product-img-wrapper img {
        transform: scale(1.1);
    }

    .badge-custom {
        background-color: var(--olive);
        color: var(--cream);
        padding: 6px 16px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }

    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    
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
            Layanan Kami
        </span>
        <h1 class="fw-bold text-brown-dark mb-3" style="font-size: 2.5rem;">
            Temukan Solusi IT Terbaik
        </h1>
        <p class="text-brown-light mt-3" style="font-size: 18px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Jelajahi berbagai pilihan layanan pengembangan aplikasi dan website kami.
        </p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5">
            @forelse($products as $product)
            <div class="col-md-6 col-lg-4 reveal">
                <div class="product-card d-flex flex-column">
                    <div class="product-img-wrapper">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://ui-avatars.com/api/?name=P&background=F2EDE4&color=5C4633&size=128' }}" alt="{{ $product->name }}">
                        @if($product->status == 'Aktif')
                        <div class="position-absolute" style="top: 20px; left: 20px;">
                            <span class="badge-custom">Tersedia</span>
                        </div>
                        @endif
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <p class="text-brown-light mb-2" style="font-size: 14px;">{{ $product->location ?? 'Indonesia' }}</p>
                        <h5 class="fw-bold text-brown-dark mb-3">{{ $product->name }}</h5>
                        <p class="text-brown-light line-clamp-2 mb-4 flex-grow-1" style="font-size: 14px;">
                            {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-4" style="border-top: 1px solid rgba(92, 70, 51, 0.1);">
                            <div>
                                <p class="mb-0 text-brown-light" style="font-size: 12px;">Mulai dari</p>
                                <p class="fw-bold text-brown-dark mb-0" style="font-size: 18px;">{{ $product->price ?? 'Hubungi Kami' }}</p>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="btn-brown-dark">
                                Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-brown-light py-5">
                <i class="fas fa-box-open mb-3 d-block" style="font-size: 48px; opacity: 0.5;"></i>
                <p style="font-size: 18px;">Belum ada produk yang dipublikasikan saat ini.</p>
            </div>
            @endforelse
        </div>

        @if($products->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $products->links() }}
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