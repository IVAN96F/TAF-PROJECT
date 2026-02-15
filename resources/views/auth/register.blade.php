<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Modern Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>

<body class="bg-main d-flex align-items-center justify-content-center min-vh-100 p-3">

    <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center mb-5">
            <a href="/" class="text-decoration-none">
                <h1 class="fw-800 text-gradient fs-1"><span class="text-primary-gradient">TEAK ABADI</span> FURNITURE
                </h1>
            </a>
        </div>

        <div class="glass-card p-5 rounded-4 shadow-2xl">
            <h3 class="fw-800 text-white mb-4 text-center">Daftar Akun Baru</h3>

            @if($errors->any())
                <div class="alert glass border-danger text-danger small mb-4 py-2">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="small text-secondary fw-bold mb-1">Nama Lengkap</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-user position-absolute top-50 translate-middle-y ms-3 text-secondary"></i>
                        <input type="text" name="name" class="form-control glass text-white border-0 py-3 ps-5"
                            placeholder="John Doe" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small text-secondary fw-bold mb-1">Email Address</label>
                    <div class="position-relative">
                        <i
                            class="fa-solid fa-envelope position-absolute top-50 translate-middle-y ms-3 text-secondary"></i>
                        <input type="email" name="email" class="form-control glass text-white border-0 py-3 ps-5"
                            placeholder="name@example.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small text-secondary fw-bold mb-1">Password</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-lock position-absolute top-50 translate-middle-y ms-3 text-secondary"></i>
                        <input type="password" name="password" class="form-control glass text-white border-0 py-3 ps-5"
                            placeholder="••••••••" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="small text-secondary fw-bold mb-1">Konfirmasi Password</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-key position-absolute top-50 translate-middle-y ms-3 text-secondary"></i>
                        <input type="password" name="password_confirmation"
                            class="form-control glass text-white border-0 py-3 ps-5" placeholder="••••••••" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-lg mb-4">DAFTAR SEKARANG</button>
            </form>

            <div class="text-center">
                <p class="text-secondary small mb-1">Sudah punya akun?</p>
                <a href="/login" class="text-primary-gradient fw-bold text-decoration-none">Login ke Akun</a>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>AOS.init();</script>
</body>

</html>