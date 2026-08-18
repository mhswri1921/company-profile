@php $company = $company ?? \App\Models\CompanyProfile::first(); @endphp

<footer class="bg-brown-dark text-cream pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="bg-olive text-cream rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h5 class="fw-bold mb-0">{{ $company->company_name ?? 'PT Solusi Koneksi Anda' }}</h5>
                </div>
                <p class="text-cream opacity-75 small" style="max-width: 300px;">
                    {{ \Illuminate\Support\Str::limit($company->about ?? 'Mitra terpercaya Anda dalam pengembangan aplikasi dan solusi digital.', 120) }}
                </p>
            </div>
            
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold mb-3 text-olive">Tautan</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ route('home') }}" class="text-cream text-decoration-none opacity-75 small">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="text-cream text-decoration-none opacity-75 small">Tentang Kami</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-cream text-decoration-none opacity-75 small">Layanan</a></li>
                    <li><a href="{{ route('articles.index') }}" class="text-cream text-decoration-none opacity-75 small">Artikel</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="fw-bold mb-3 text-olive">Layanan Kami</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    @foreach(\App\Models\Product::where('status', 'Aktif')->take(4)->get() as $product)
                        <li><a href="{{ route('products.show', $product->id) }}" class="text-cream text-decoration-none opacity-75 small">{{ $product->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-olive">Kontak</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 small">
                    <li class="d-flex align-items-start gap-2 opacity-75">
                        <i class="fas fa-map-marker-alt mt-1"></i>
                        <span>{{ $company->address ?? 'Jl. Sudirman No. 123, Jakarta Selatan' }}</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 opacity-75">
                        <i class="fas fa-phone-alt"></i>
                        <span>{{ $company->phone ?? '+62 812 - 3456 - 7890' }}</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 opacity-75">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $company->email ?? 'info@solusikoneksi.id' }}</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="border-cream mt-4 mb-3">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="small opacity-50 mb-0">&copy; {{ date('Y') }} {{ $company->company_name ?? 'PT Solusi Koneksi Anda' }}. All rights reserved.</p>
            <div class="d-flex gap-3">
                <a href="#" class="text-cream text-decoration-none opacity-50 small">Kebijakan Privasi</a>
                <a href="#" class="text-cream text-decoration-none opacity-50 small">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>