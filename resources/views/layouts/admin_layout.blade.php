<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Modern Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-main">

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="glass min-vh-100 d-none d-lg-block p-4" style="width: 280px; background: rgba(255,255,255,0.85);">
            <a class="navbar-brand d-block mb-5" href="/">
                <img src="{{ asset('storage/fotos/Desain tanpa judul_20260205_182326_0000.png') }}"
                    alt="Teak Abadi Logo" height="40" class="me-2">
                <span class="text-primary-gradient fw-bold">ADMIN</span>
            </a>

            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="/admin"
                        class="nav-link p-3 rounded-3 glass {{ Request::is('admin') ? 'text-primary active' : 'text-white' }}">
                        <i class="fa-solid fa-gauge me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/" class="nav-link p-3 rounded-3 text-white">
                        <i class="fa-solid fa-eye me-2"></i> Lihat Toko
                    </a>
                </li>
                <li class="nav-item mt-5">
                    <a href="/logout" class="nav-link p-3 rounded-3 text-danger">
                        <i class="fa-solid fa-sign-out me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <nav class="navbar glass rounded-4 mb-4 d-lg-none">
                <div class="container-fluid">
                    <a class="navbar-brand" href="/">
                        <img src="{{ asset('storage/fotos/Desain tanpa judul_20260205_182326_0000.png') }}" alt="Logo"
                            height="30">
                    </a>
                    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse"
                        data-bs-target="#adminNav">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="collapse navbar-collapse" id="adminNav">
                        <ul class="navbar-nav py-3">
                            <li class="nav-item"><a href="/admin" class="nav-link">Dashboard</a></li>
                            <li class="nav-item"><a href="/" class="nav-link">Lihat Toko</a></li>
                            <li class="nav-item"><a href="/logout" class="nav-link text-danger">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>