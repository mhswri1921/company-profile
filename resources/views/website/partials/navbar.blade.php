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

    .navbar-wrapper {
        position: sticky;
        top: 16px;
        z-index: 1050;
    }

    .navbar-inner {
        background: rgba(250, 247, 242, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 32px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        border: 1px solid rgba(92, 70, 51, 0.1);
        height: 64px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 16px;
    }
    .navbar-inner:hover {
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
    }
    @media (min-width: 992px) {
        .navbar-inner {
            height: 80px;
            padding: 0 32px;
        }
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 10;
        text-decoration: none;
    }
    .logo-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 16px;
        background-color: var(--olive);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .logo-icon-box:hover {
        transform: rotate(6deg);
    }
    @media (min-width: 992px) {
        .logo-icon-box {
            width: 40px;
            height: 40px;
        }
    }
    .logo-text-main {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--brown-dark);
        line-height: 1.1;
    }
    @media (min-width: 992px) {
        .logo-text-main { font-size: 18px; }
    }
    .logo-text-sub {
        font-size: 8px;
        color: var(--brown-light);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    @media (min-width: 992px) {
        .logo-text-sub { font-size: 10px; }
    }

    .desktop-menu {
        display: none;
        align-items: center;
        gap: 32px;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        list-style: none;
        padding: 0;
        margin: 0;
    }
    @media (min-width: 992px) {
        .desktop-menu { display: flex; }
    }
    .nav-link-custom {
        font-size: 14px;
        font-weight: 500;
        color: var(--brown);
        text-decoration: none;
        position: relative;
        transition: color 0.3s ease;
        padding-bottom: 6px;
    }
    .nav-link-custom::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        height: 2px;
        width: 0;
        background-color: var(--olive);
        transition: width 0.3s ease;
    }
    .nav-link-custom:hover {
        color: var(--olive);
    }
    .nav-link-custom:hover::after {
        width: 100%;
    }
    .nav-link-custom.active {
        color: var(--olive);
    }
    .nav-link-custom.active::after {
        width: 100%;
    }

    .cta-container {
        display: none;
        align-items: center;
        z-index: 10;
    }
    @media (min-width: 992px) {
        .cta-container { display: flex; }
    }
    .btn-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: var(--olive);
        color: var(--cream);
        font-weight: 600;
        font-size: 14px;
        padding: 10px 20px;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn-cta:hover {
        background-color: var(--olive-light);
        color: var(--cream);
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }
    .btn-cta:active {
        background-color: var(--brown-dark);
        transform: scale(0.95);
        box-shadow: none;
    }

    .mobile-toggle {
        display: inline-flex;
        align-items: center;
        padding: 8px;
        background: transparent;
        border: none;
        color: var(--brown-dark);
        z-index: 10;
    }
    @media (min-width: 992px) {
        .mobile-toggle { display: none; }
    }
    .mobile-toggle:active {
        transform: scale(0.9);
    }

    .mobile-menu {
        margin-top: 8px;
        background: rgba(250, 247, 242, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 32px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        border: 1px solid rgba(92, 70, 51, 0.1);
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-in-out;
    }
    .mobile-menu.show {
        max-height: 500px;
    }
    @media (min-width: 992px) {
        .mobile-menu { display: none; }
    }

    .mobile-nav-link {
        display: block;
        padding: 8px 0;
        font-size: 14px;
        font-weight: 500;
        color: var(--brown);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .mobile-nav-link:hover, .mobile-nav-link.active {
        color: var(--olive);
        font-weight: 700;
    }
    .btn-cta-mobile {
        display: block;
        margin-top: 16px;
        text-align: center;
        background-color: var(--olive);
        color: var(--cream);
        font-weight: 600;
        font-size: 14px;
        padding: 12px 20px;
        border-radius: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-cta-mobile:hover {
        background-color: var(--olive-light);
        color: var(--cream);
    }
    .btn-cta-mobile:active {
        background-color: var(--brown-dark);
        transform: scale(0.95);
    }
</style>

<div class="navbar-wrapper">
    <div class="container">
        <div class="navbar-inner">
            
            <a href="{{ route('home') }}" class="logo-container">
                @if (!empty($company->logo) && file_exists(public_path('storage/' . $company->logo)))
                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" style="width: 32px; height: 32px; border-radius: 12px; object-fit: contain;">
                @else
                    <div class="logo-icon-box">
                        <i class="fas fa-network-wired" style="color: var(--cream); font-size: 16px;"></i>
                    </div>
                @endif
                <div class="d-flex flex-column">
                    <span class="logo-text-main">{{ $company->company_name ?? 'PropertiKu' }}</span>
                    <span class="logo-text-sub">Company Profile</span>
                </div>
            </a>

            <ul class="desktop-menu">
                <li>
                    <a href="{{ route('home') }}" class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                </li>
                <li>
                    <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}">Tentang</a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="nav-link-custom {{ request()->routeIs('products.*') ? 'active' : '' }}">Proyek</a>
                </li>
                <li>
                    <a href="{{ route('gallery.index') }}" class="nav-link-custom {{ request()->routeIs('gallery.*') ? 'active' : '' }}">Galeri</a>
                </li>
                <li>
                    <a href="{{ route('articles.index') }}" class="nav-link-custom {{ request()->routeIs('articles.*') ? 'active' : '' }}">Berita</a>
                </li>
            </ul>

            <div class="cta-container">
                <a href="{{ route('contact') }}" class="btn-cta">
                    Hubungi Kami
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <button id="mobile-menu-toggle" type="button" class="mobile-toggle" aria-label="Toggle Menu">
                <i class="fas fa-bars" style="font-size: 24px;" id="toggle-icon"></i>
            </button>
        </div>

        <div id="mobile-menu" class="mobile-menu">
            <ul style="list-style: none; padding: 16px 24px; margin: 0;">
                <li>
                    <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                </li>
                <li>
                    <a href="{{ route('profile') }}" class="mobile-nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Tentang</a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="mobile-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Proyek</a>
                </li>
                <li>
                    <a href="{{ route('gallery.index') }}" class="mobile-nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">Galeri</a>
                </li>
                <li>
                    <a href="{{ route('articles.index') }}" class="mobile-nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Berita</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}" class="btn-cta-mobile">
                        Hubungi Kami
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const toggleIcon = document.getElementById('toggle-icon');
        let isOpen = false;

        mobileBtn?.addEventListener('click', function() {
            isOpen = !isOpen;
            if (isOpen) {
                mobileMenu.classList.add('show');
                toggleIcon.classList.remove('fa-bars');
                toggleIcon.classList.add('fa-times');
            } else {
                mobileMenu.classList.remove('show');
                toggleIcon.classList.remove('fa-times');
                toggleIcon.classList.add('fa-bars');
            }
        });

        document.addEventListener('click', function(event) {
            const isClickInside = mobileBtn?.contains(event.target) || mobileMenu?.contains(event.target);
            if (!isClickInside && isOpen) {
                isOpen = false;
                mobileMenu.classList.remove('show');
                toggleIcon.classList.remove('fa-times');
                toggleIcon.classList.add('fa-bars');
            }
        });
    });
</script>
@endpush