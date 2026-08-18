<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; Admin Panel</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 260px;
            background: white;
            border-right: 1px solid #e9ecef;
            transition: transform 0.3s ease;
            z-index: 1050;
        }
        .sidebar-nav { overflow-y: auto; height: calc(100vh - 120px); }
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            color: #495057;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .nav-link-custom:hover { background-color: #f8f9fa; color: #0d6efd; }
        .nav-link-custom.active { background-color: #e7f1ff; color: #0d6efd; font-weight: 600; }
        .main-content { margin-left: 260px; transition: margin 0.3s ease; }
        .navbar-admin {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e9ecef;
        }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="p-3 border-bottom d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">CompanyProfile</h6>
                <small class="text-muted">Admin Panel</small>
            </div>
        </div>

        <nav class="sidebar-nav p-3">
            <p class="text-muted text-uppercase fw-bold mb-2" style="font-size: 11px;">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('company-profile.edit') }}" class="nav-link-custom {{ request()->routeIs('company-profile.*') ? 'active' : '' }}">
                <i class="fas fa-id-card"></i><span>Company Profile</span>
            </a>

            <p class="text-muted text-uppercase fw-bold mt-4 mb-2" style="font-size: 11px;">Konten</p>
            <a href="{{ route('admin.products.index') }}" class="nav-link-custom {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i><span>Produk</span>
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="nav-link-custom {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <i class="fas fa-images"></i><span>Galeri</span>
            </a>
            <a href="{{ route('admin.articles.index') }}" class="nav-link-custom {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i><span>Artikel</span>
            </a>

            <p class="text-muted text-uppercase fw-bold mt-4 mb-2" style="font-size: 11px;">Interaksi</p>
            <a href="{{ route('contacts.index') }}" class="nav-link-custom {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i><span>Pesan</span>
            </a>
        </nav>

        <div class="p-3 border-top">
            <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-3 mb-2">
                <img src="https://ui-avatars.com/api/?name=Admin&background=0d6efd&color=fff" class="rounded-circle" style="width: 36px; height: 36px;" alt="avatar">
                <div class="overflow-hidden">
                    <p class="mb-0 fw-bold text-dark" style="font-size: 14px;">Administrator</p>
                    <small class="text-muted text-truncate d-block">admin@company.com</small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        <nav class="navbar navbar-expand-lg sticky-top navbar-admin py-3">
            <div class="container-fluid px-4">
                <button class="btn btn-light d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="d-none d-md-block">
                    <h1 class="h4 mb-0 fw-bold">@yield('header_title', 'Dashboard')</h1>
                    <small class="text-muted">@yield('header_subtitle', 'Selamat datang kembali, Admin')</small>
                </div>
                
                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-light btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i> Lihat Website
                    </a>
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center text-decoration-none">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=0d6efd&color=fff" class="rounded-circle" style="width: 32px; height: 32px;" alt="avatar">
                        <span class="ms-2 text-dark fw-medium d-none d-sm-inline">Admin</span>
                    </a>
                </div>
            </div>
        </nav>

        <main class="container-fluid p-4">
            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>