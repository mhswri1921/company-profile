@extends('layouts.website')

@section('title', 'Kontak Kami')

@section('content')

@php $company = $company ?? \App\Models\CompanyProfile::first(); @endphp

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

    /* Kartu Info Kontak */
    .info-card {
        background: white;
        border-radius: 24px;
        padding: 24px;
        border: 1px solid rgba(92, 70, 51, 0.05);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1) !important;
    }

    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: rgba(85, 107, 47, 0.1);
        color: var(--olive);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* Kartu Form */
    .form-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        border: 1px solid rgba(92, 70, 51, 0.05);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }

    /* Styling Form Input */
    .form-control-custom {
        background-color: rgba(242, 237, 228, 0.5);
        border: 1px solid rgba(92, 70, 51, 0.2);
        border-radius: 12px;
        padding: 12px 16px;
        color: var(--brown-dark);
        transition: all 0.3s ease;
    }
    .form-control-custom:focus {
        background-color: white;
        border-color: var(--olive);
        box-shadow: 0 0 0 0.2rem rgba(85, 107, 47, 0.25);
        outline: none;
    }
    .form-control-custom::placeholder {
        color: rgba(139, 111, 78, 0.5);
    }

    /* Tombol Kustom */
    .btn-olive {
        background-color: var(--olive); color: var(--cream); border: none;
        transition: all 0.3s ease-out; font-weight: 600; padding: 14px 32px;
        border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        box-shadow: 0 4px 6px -1px rgba(85, 107, 47, 0.3);
    }
    .btn-olive:hover {
        background-color: var(--olive-light); color: var(--cream); transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(85, 107, 47, 0.3);
    }
    .btn-olive:active { transform: scale(0.95); }
</style>

<section class="bg-cream-dark py-5 reveal">
    <div class="container text-center py-4 py-lg-5">
        <span class="badge rounded-pill mb-3" style="background-color: rgba(85, 107, 47, 0.1); color: var(--olive); padding: 8px 16px; font-size: 14px; font-weight: 600;">
            Hubungi Kami
        </span>
        <h1 class="fw-bold text-brown-dark mb-3" style="font-size: 2.5rem;">
            Mari Berbicara Dengan Kami
        </h1>
        <p class="text-brown-light mt-3" style="font-size: 18px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Punya pertanyaan atau ingin berkonsultasi? Tim kami siap membantu Anda. Isi form di bawah ini atau hubungi kami langsung.
        </p>
    </div>
</section>

<section class="py-5 bg-cream">
    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5">
            
            {{-- Info Kontak --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <div class="info-card reveal">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-brown-dark mb-1" style="font-size: 16px;">Alamat Kantor</h5>
                                <p class="text-brown-light mb-0" style="font-size: 14px; line-height: 1.6;">{{ $company->address ?? 'Jl. Sudirman No. 123, Jakarta Selatan, DKI Jakarta 10220' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-brown-dark mb-1" style="font-size: 16px;">Nomor Telepon</h5>
                                <p class="text-brown-light mb-0" style="font-size: 14px; line-height: 1.6;">{{ $company->phone ?? '+62 812 - 3456 - 7890' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-brown-dark mb-1" style="font-size: 16px;">Email</h5>
                                <p class="text-brown-light mb-0" style="font-size: 14px; line-height: 1.6;">{{ $company->email ?? 'info@solusikoneksi.id' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Kontak --}}
            <div class="col-lg-8">
                <div class="form-card reveal">
                    <h2 class="fw-bold text-brown-dark mb-4">Kirim Pesan</h2>
                    
                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius: 12px; border: none; background-color: rgba(220, 252, 231, 0.8); color: #065F46;">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label text-brown-dark mb-2" style="font-size: 14px; font-weight: 500;">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" required>
                                @error('name') <div class="invalid-feedback d-block mt-1" style="font-size: 12px;">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-brown-dark mb-2" style="font-size: 14px; font-weight: 500;">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="john@email.com" required>
                                @error('email') <div class="invalid-feedback d-block mt-1" style="font-size: 12px;">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label text-brown-dark mb-2" style="font-size: 14px; font-weight: 500;">Subjek <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Ingin bertanya seputar produk" required>
                            @error('subject') <div class="invalid-feedback d-block mt-1" style="font-size: 12px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label text-brown-dark mb-2" style="font-size: 14px; font-weight: 500;">Pesan <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-custom @error('message') is-invalid @enderror" id="message" name="message" rows="5" placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback d-block mt-1" style="font-size: 12px;">{{ $message }}</div> @enderror
                        </div>
                        
                        <button type="submit" class="btn-olive">
                            Kirim Pesan <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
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