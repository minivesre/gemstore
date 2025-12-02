<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Bookstore</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet" />

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #eef2ff);
        }

        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }

        .hero h1 {
            color: #1e293b;
        }

        .hero p {
            color: #475569;
            max-width: 480px;
        }

        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }

        .btn-outline-primary {
            color: #4f46e5;
            border-color: #4f46e5;
        }

        .btn-outline-primary:hover {
            background-color: #4f46e5;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <span style="color:#4f46e5;">Laravel</span> Bookstore
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav align-items-center">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/home') }}">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="btn btn-primary px-3 py-1 fw-semibold" href="{{ route('login') }}">Login</a>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="btn btn-outline-primary px-3 py-1 fw-semibold" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero">
        <h1 class="display-4 fw-bold">Selamat Datang di Laravel Bookstore</h1>
        <p class="lead mt-3 mb-4">Temukan dan beli buku favoritmu dengan mudah.</p>

        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">Login</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">Register</a>
                @endif
            </div>
        @else
            <a href="{{ url('/home') }}" class="btn btn-success btn-lg px-4">Masuk ke Dashboard</a>
        @endguest
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
