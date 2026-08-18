<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') &middot; PT Solusi Koneksi Anda</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAF7F2;
            color: #5C4633;
        }

        /* Warna */
        .text-cream {
            color: #FAF7F2;
        }
        .bg-cream {
            background-color: #FAF7F2;
        }
        .bg-cream-dark {
            background-color: #F2EDE4;
        }
        .text-brown {
            color: #5C4633;
        }
        .text-brown-dark {
            color: #3E2C1C;
        }
        .text-brown-light {
            color: #8B6F4E;
        }
        .bg-brown-dark {
            background-color: #3E2C1C;
        }
        .bg-olive {
            background-color: #556B2F;
        }
        .text-olive {
            color: #556B2F;
        }
        .border-cream {
            border-color: rgba(250, 247, 242, 0.1) !important;
        }

        /* Button Custom */
        .btn-olive {
            background-color: #556B2F;
            color: #FAF7F2;
            border: none;
        }
        .btn-olive:hover {
            background-color: #6B8E23;
            color: #FAF7F2;
        }
        .btn-outline-brown {
            border: 2px solid #5C4633;
            color: #5C4633;
            background: transparent;
        }
        .btn-outline-brown:hover {
            background-color: #5C4633;
            color: #FAF7F2;
        }

        /* Link */
        a {
            text-decoration: none;
        }

        /* Navbar Sticky */
        .navbar-sticky {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: rgba(250, 247, 242, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e5ddd4;
        }

        /* Navbar Brand */
        .navbar-brand-custom {
            font-weight: 700;
            font-size: 20px;
            color: #3E2C1C;
        }
        .navbar-brand-custom small {
            display: block;
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8B6F4E;
            font-weight: 500;
        }

        /* Navbar Link */
        .nav-link-custom {
            color: #5C4633;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 16px;
            transition: color 0.2s;
            position: relative;
        }
        .nav-link-custom:hover {
            color: #3E2C1C;
        }
        .nav-link-custom.active {
            color: #3E2C1C;
            font-weight: 600;
        }
        .nav-link-custom.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 16px;
            right: 16px;
            height: 2px;
            background: #556B2F;
            border-radius: 2px;
        }

        /* Footer */
        .footer-custom {
            background: #3E2C1C;
            color: #FAF7F2;
            padding: 40px 0;
            margin-top: auto;
        }
        .footer-custom .footer-brand {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .footer-custom .footer-sub {
            color: #8B6F4E;
            font-size: 14px;
        }
        .footer-custom .footer-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 20px;
            margin-top: 20px;
            font-size: 13px;
            color: #8B6F4E;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .navbar-collapse-custom {
                background: white;
                padding: 16px 20px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                margin-top: 12px;
            }
            .nav-link-custom.active::after {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- NAVBAR --}}
    @include('website.partials.navbar')

    {{-- CONTENT --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('website.partials.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')
</body>
</html>