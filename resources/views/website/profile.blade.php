@extends('layouts.website')

@section('title', 'Profil Perusahaan')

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

    /* Tombol Kustom */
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

    /* Kartu & Gambar */
    .vision-card {
        background: white; 
        border-radius: 2rem; 
        padding: 40px; 
        border: 1px solid rgba(92, 70, 51, 0.1); 
        height: 100%; 
        transition: all 0.5s ease;
    }
    .vision-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.15) !important;
    }

    .img-zoom-container { overflow: hidden; border-radius: 2rem; transition: all 0.5s ease; }
    .img-zoom-container:hover { transform: translateY(-8px); box-shadow: 0 1rem 3rem rgba(0,0,0,.15) !important; }
    .img-zoom-container img { transition: transform 0.7s ease-out; height: 450px; object-fit: cover; }
    .img-zoom-container:hover img { transform: scale(1.1); }
</style>

<section class="bg-cream-dark py-5 reveal">
    <div class="container text-center py-4 py-lg-5">
        <span class="badge rounded-pill mb-3" style="background-color: rgba(85, 107, 47, 0.1); color: var(--olive); padding: 8px 16px; font-size: 14px; font-weight: 600;">
            Tentang Kami
        </span>
        <h1 class="fw-bold text-brown-dark mb-3" style="font-size: 2.5rem;">
            Mengenal {{ $company->company_name ?? 'PT Solusi Koneksi Anda' }}
        </h1>
        <p class="text-brown-light mt-3" style="font-size: 18px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Mitra terpercaya Anda dalam pengembangan aplikasi dan solusi digital.
        </p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <div class="img-zoom-container shadow overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="img-fluid w-100" alt="Tim Kami">
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Perusahaan Kami</span>
                <h2 class="fw-bold text-brown-dark mt-2 mb-4" style="font-size: 32px;">Tentang Perusahaan</h2>
                <p class="text-brown-light lh-lg mb-4" style="font-size: 16px;">
                    {{ $company->about ?? 'Perusahaan kami berkomitmen untuk memberikan layanan IT terbaik. Dengan pengalaman lebih dari satu dekade, kami telah membantu ratusan bisnis menemukan solusi digital yang tepat.' }}
                </p>
                <a href="{{ route('contact') }}" class="btn-olive">
                    Hubungi Kami <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-cream-dark">
    <div class="container py-4 py-lg-5 text-center reveal">
        <span class="text-olive fw-semibold text-uppercase" style="font-size: 14px; letter-spacing: 1px;">Perjalanan Kami</span>
        <h2 class="fw-bold text-brown-dark mt-2 mb-4" style="font-size: 32px;">Sejarah Perusahaan</h2>
        <p class="text-brown-light lh-lg" style="max-width: 800px; margin: 0 auto; font-size: 16px;">
            {{ $company->history ?? 'Didirikan dengan visi untuk mengubah lanskap digital di Indonesia, perusahaan kami memulai perjalanan dari sebuah tim kecil. Kini, kami telah berkembang menjadi salah satu penyedia solusi IT tepercaya dengan berbagai klien strategis.' }}
        </p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            <div class="col-md-6 reveal">
                <div class="vision-card text-center shadow-sm">
                    <div class="bg-olive text-cream rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 72px; height: 72px;">
                        <i class="fas fa-eye fs-3"></i>
                    </div>
                    <h4 class="fw-bold text-brown-dark mb-3">Visi Kami</h4>
                    <p class="text-brown-light lh-lg" style="font-size: 15px;">{{ $company->vision ?? 'Menjadi perusahaan penyedia layanan IT terkemuka yang memberikan nilai tambah berkelanjutan bagi stakeholder dan masyarakat.' }}</p>
                </div>
            </div>
            <div class="col-md-6 reveal">
                <div class="vision-card text-center shadow-sm">
                    <div class="bg-olive text-cream rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 72px; height: 72px;">
                        <i class="fas fa-bullseye fs-3"></i>
                    </div>
                    <h4 class="fw-bold text-brown-dark mb-3">Misi Kami</h4>
                    <p class="text-brown-light lh-lg" style="font-size: 15px; white-space: pre-line;">{{ $company->mission ?? '1. Memberikan produk digital berkualitas tinggi. 2. Mengutamakan kepuasan pelanggan. 3. Membangun ekosistem teknologi yang berkelanjutan.' }}</p>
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