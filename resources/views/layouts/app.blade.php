<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Bago's Farm, Info penjualan telur dan pakan ayam")</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* --- STYLE UMUM --- */
        .hero-section {
            background-color: #6a8d6b;
            color: rgb(191, 225, 197);
            padding: 40px 0;
            margin-bottom: 20px;
        }
        .card-icon {
            opacity: 0.7;
        }
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* --- STYLING KHUSUS LOGIN --- */
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .login-background {
            background-image: url('{{ asset('image/LoginBG.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            margin: 0;
            padding: 0;
        }
        .login-overlay {
            position: absolute;
            inset: 0;
            background-color: rgba(0,0,0,0.5);
        }

        .card {
            background-color: rgba(69, 159, 90, 0.9);
            backdrop-filter: blur(6px);
        }

        body, html {
            height: 100%;
            overflow: hidden;
        }

        /* --- STYLING KHUSUS DASHBOARD --- */
        .dashboard-body {
            background: #5fd082;
            font-family: 'Poppins', sans-serif;
        }
        nav {
            background-color: #1b5e20;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
        }
        .dashboard-container {
            padding: 4rem 3rem;
        }
        .card {
            border: none;
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card .card-icon {
            opacity: 0.8;
        }
        h2 {
            font-weight: 700;
        }
        .alert-info {
            background: #e3f2fd;
            border: none;
            color: #0d47a1;
        }
    </style>
</head>
<body class="@if(Request::is('masuk') || Request::is('pengelolaan') || Request::is('profile')) dashboard-body @endif">

    @unless (Request::is('/'))
        @include('components.navbar')
    @endunless

    @if (Request::is('/'))
        @yield('content')
    @else
        <div class="container mt-4">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
    @endif

    @unless (Request::is('/'))
        @include('components.footer')
    @endunless

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
