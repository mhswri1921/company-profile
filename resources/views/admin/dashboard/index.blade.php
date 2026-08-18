@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<style>
    .welcome-banner {
        background: linear-gradient(135deg, #5C4633 0%, #3E2C1C 100%);
        color: white;
        border-radius: 16px;
        padding: 32px;
        position: relative;
        overflow: hidden;
    }
    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -60%;
        right: -5%;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.04);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: 20%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
    }
    .welcome-banner .banner-content {
        position: relative;
        z-index: 2;
    }

    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 22px 24px;
        border: 1px solid #E5DDD0;
        transition: all 0.3s ease;
        cursor: default;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(62, 44, 28, 0.10);
        border-color: #C4B5A0;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .stat-icon.blue { background: #DBEAFE; color: #2563EB; }
    .stat-icon.indigo { background: #E0E7FF; color: #4F46E5; }
    .stat-icon.green { background: #D1FAE5; color: #059669; }
    .stat-icon.amber { background: #FEF3C7; color: #D97706; }

    .badge-status {
        font-weight: 500;
        font-size: 11px;
        padding: 4px 12px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-status.active { background: #D1FAE5; color: #065F46; }
    .badge-status.photo { background: #F2EDE4; color: #5C4633; }
    .badge-status.waiting { background: #FEE2E2; color: #DC2626; }
    .badge-status.new { background: #E8F0D8; color: #556B2F; font-size: 9px; padding: 2px 10px; }

    .btn-olive {
        background-color: #556B2F;
        color: #FAF7F2;
        border: none;
        transition: all 0.3s ease;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 9999px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-olive:hover {
        background-color: #6B8E23;
        color: #FAF7F2;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(85, 107, 47, 0.25);
    }

    .btn-outline-cream {
        border: 2px solid #FAF7F2;
        color: #FAF7F2;
        background: transparent;
        transition: all 0.3s ease;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 9999px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-outline-cream:hover {
        background-color: #FAF7F2;
        color: #3E2C1C;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    .btn-link-custom {
        color: #556B2F;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 6px 12px;
        border-radius: 9999px;
        font-size: 13px;
        text-decoration: none;
    }
    .btn-link-custom:hover {
        background-color: #F2EDE4;
        color: #3E2C1C;
    }

    .card-custom {
        border: 1px solid #E5DDD0;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(62, 44, 28, 0.06);
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
    }
    .card-custom:hover {
        box-shadow: 0 8px 24px rgba(62, 44, 28, 0.08);
    }
    .card-custom .card-header-custom {
        background: white;
        border-bottom: 1px solid #F2EDE4;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-custom .card-header-custom h5 {
        margin: 0;
        color: #3E2C1C;
        font-weight: 600;
        font-size: 16px;
    }
    .card-custom .card-body-custom {
        padding: 0;
    }

    .list-item-custom {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 20px;
        border-bottom: 1px solid #F2EDE4;
        transition: background 0.2s;
        cursor: default;
    }
    .list-item-custom:last-child { border-bottom: none; }
    .list-item-custom:hover { background: #FAF7F2; }
    .list-item-custom .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .list-item-custom .item-content {
        flex: 1;
        min-width: 0;
    }
    .list-item-custom .item-content .item-title {
        margin: 0;
        font-weight: 600;
        color: #3E2C1C;
    }
    .list-item-custom .item-content .item-sub {
        margin: 0;
        color: #8B6F4E;
        font-size: 13px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .list-item-custom .item-time {
        color: #8B6F4E;
        font-size: 12px;
        flex-shrink: 0;
    }
    .list-item-custom .item-price {
        font-weight: 700;
        color: #3E2C1C;
        flex-shrink: 0;
    }

    .text-brown { color: #5C4633; }
    .text-brown-dark { color: #3E2C1C; }
    .text-brown-light { color: #8B6F4E; }
    .bg-cream { background: #FAF7F2; }
    .bg-cream-dark { background: #F2EDE4; }

    @media (max-width: 576px) {
        .welcome-banner { padding: 20px; }
        .stat-card { padding: 16px 18px; }
        .list-item-custom {
            flex-wrap: wrap;
            gap: 8px;
        }
        .list-item-custom .item-time {
            width: 100%;
            margin-left: 54px;
        }
    }
</style>

<div class="welcome-banner mb-4">
    <div class="banner-content">
        <h2 class="fw-bold mb-2" style="font-size: 28px;">Selamat Datang Kembali, Admin! 👋</h2>
        <p style="color: #D5CDC4; margin-bottom: 20px; max-width: 550px; font-size: 15px;">
            Berikut adalah ringkasan aktivitas dan perkembangan website Company Profile Anda hari ini.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.articles.create') }}" class="btn-olive">
                <i class="fas fa-plus me-1"></i> Tulis Artikel Baru
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn-outline-cream">
                <i class="fas fa-plus me-1"></i> Tambah Produk
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon blue">
                    <i class="fas fa-box"></i>
                </div>
                <span class="badge-status active">
                    <i class="fas fa-circle" style="font-size: 6px;"></i> Aktif
                </span>
            </div>
            <h6 style="color: #8B6F4E; font-size: 13px; font-weight: 500; margin-bottom: 2px;">Total Produk</h6>
            <h3 style="color: #3E2C1C; font-weight: 700; margin: 0; font-size: 32px;">{{ $totalProducts }}</h3>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon indigo">
                    <i class="fas fa-newspaper"></i>
                </div>
                <span class="badge-status active">
                    <i class="fas fa-circle" style="font-size: 6px;"></i> Aktif
                </span>
            </div>
            <h6 style="color: #8B6F4E; font-size: 13px; font-weight: 500; margin-bottom: 2px;">Total Artikel</h6>
            <h3 style="color: #3E2C1C; font-weight: 700; margin: 0; font-size: 32px;">{{ $totalArticles }}</h3>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon green">
                    <i class="fas fa-images"></i>
                </div>
                <span class="badge-status photo">
                    <i class="fas fa-circle" style="font-size: 6px;"></i> Foto
                </span>
            </div>
            <h6 style="color: #8B6F4E; font-size: 13px; font-weight: 500; margin-bottom: 2px;">Total Galeri</h6>
            <h3 style="color: #3E2C1C; font-weight: 700; margin: 0; font-size: 32px;">{{ $totalGalleries }}</h3>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon amber">
                    <i class="fas fa-envelope"></i>
                </div>
                <span class="badge-status waiting">
                    <i class="fas fa-circle" style="font-size: 6px;"></i> Menunggu
                </span>
            </div>
            <h6 style="color: #8B6F4E; font-size: 13px; font-weight: 500; margin-bottom: 2px;">Pesan Masuk</h6>
            <h3 style="color: #3E2C1C; font-weight: 700; margin: 0; font-size: 32px;">{{ $totalContacts }}</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5><i class="fas fa-envelope me-2" style="color: #556B2F;"></i> Pesan Terbaru</h5>
                <a href="{{ route('contacts.index') }}" class="btn-link-custom">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom">
                <div class="list-item-custom">
                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=556B2F&color=fff&size=40" class="avatar" alt="avatar">
                    <div class="item-content">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="item-title">Budi Santoso</p>
                            <span class="item-time">2 jam lalu</span>
                        </div>
                        <p class="item-sub">Halo, saya tertarik dengan produk PropertiKu Residence...</p>
                    </div>
                    <span class="badge-status new">
                        <i class="fas fa-circle" style="font-size: 5px;"></i> Baru
                    </span>
                </div>

                <div class="list-item-custom">
                    <img src="https://ui-avatars.com/api/?name=Citra+Lestari&background=8B6F4E&color=fff&size=40" class="avatar" alt="avatar">
                    <div class="item-content">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="item-title">Citra Lestari</p>
                            <span class="item-time">5 jam lalu</span>
                        </div>
                        <p class="item-sub">Apakah ada ketersediaan rumah dengan 3 kamar tidur?</p>
                    </div>
                    <span class="badge-status new">
                        <i class="fas fa-circle" style="font-size: 5px;"></i> Baru
                    </span>
                </div>

                <div class="list-item-custom">
                    <img src="https://ui-avatars.com/api/?name=Andi+Wijaya&background=3E2C1C&color=fff&size=40" class="avatar" alt="avatar">
                    <div class="item-content">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="item-title">Andi Wijaya</p>
                            <span class="item-time">Kemarin</span>
                        </div>
                        <p class="item-sub">Mohon informasi detail mengenai prosedur KPR untuk produk...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5><i class="fas fa-fire me-2" style="color: #556B2F;"></i> Produk Populer</h5>
            </div>
            <div class="card-body-custom">
                <div class="list-item-custom">
                    <div class="bg-cream rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: #556B2F; flex-shrink: 0;">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="item-content">
                        <p class="item-title" style="font-size: 14px;">PropertiKu Residence</p>
                        <p class="item-sub" style="font-size: 12px;">Jakarta Selatan</p>
                    </div>
                    <span class="item-price" style="font-size: 14px;">Rp 850Jt</span>
                </div>

                <div class="list-item-custom">
                    <div class="bg-cream rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: #556B2F; flex-shrink: 0;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="item-content">
                        <p class="item-title" style="font-size: 14px;">Grand Residence Park</p>
                        <p class="item-sub" style="font-size: 12px;">Tangerang Selatan</p>
                    </div>
                    <span class="item-price" style="font-size: 14px;">Rp 1.2M</span>
                </div>

                <div class="list-item-custom">
                    <div class="bg-cream rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: #556B2F; flex-shrink: 0;">
                        <i class="fas fa-tree"></i>
                    </div>
                    <div class="item-content">
                        <p class="item-title" style="font-size: 14px;">Harmoni Green Estate</p>
                        <p class="item-sub" style="font-size: 12px;">Bekasi Barat</p>
                    </div>
                    <span class="item-price" style="font-size: 14px;">Rp 650Jt</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection