<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modern Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top glass py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('storage/fotos/Desain tanpa judul_20260205_182326_0000.png') }}"
                    alt="Teak Abadi Logo" height="70" class="me-2">
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('tentang') ? 'active' : '' }}" href="/tentang">Tentang</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <a href="/keranjang" class="position-relative text-primary fs-5">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if(isset($cartCount) && $cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"
                                style="font-size: 0.6rem;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-primary btn-sm dropdown-toggle px-3" type="button"
                                data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end glass border-0 shadow-lg mt-2">
                                @if(Auth::user()->role == 'admin')
                                    <li><a class="dropdown-item fw-bold text-primary" href="/admin"><i
                                                class="fa-solid fa-gauge me-2"></i>Admin Panel</a></li>
                                    <li>
                                        <hr class="dropdown-divider border-secondary">
                                    </li>
                                @endif
                                <li><a class="dropdown-item" href="/logout"><i
                                            class="fa-solid fa-sign-out me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    @else
                        <a href="/login" class="btn btn-primary btn-sm px-4">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- SCROLL TOP -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTop"
        class="btn btn-primary rounded-circle shadow-lg position-fixed bottom-0 end-0 m-4 d-none"
        style="width: 50px; height: 50px; z-index: 1000;">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <footer class="pt-5 mt-5 bg-white border-top border-light">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <img src="{{ asset('storage/fotos/Desain tanpa judul_20260205_182326_0000.png') }}"
                        alt="Teak Abadi Logo" height="120" class="mb-4">
                    <p class="text-secondary pe-lg-5">Teak Abadi Furniture menghadirkan kemewahan jati abadi untuk
                        setiap sudut hunian Anda. Kualitas terbaik, desain tak lekang oleh waktu.</p>
                </div>
                <div class="col-6 col-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <h6 class="fw-bold mb-4">Navigasi</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="/tentang" class="text-secondary text-decoration-none">Tentang</a></li>
                        <li class="mb-2"><a href="/keranjang" class="text-secondary text-decoration-none">Keranjang</a>
                        </li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2" data-aos="fade-up" data-aos-delay="200">
                    <h6 class="fw-bold mb-4">Layanan</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Pemesanan Custom</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Pengiriman</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Garansi</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <h6 class="fw-bold mb-4">Kontak Kami</h6>
                    <p class="text-secondary mb-2"><i class="fa-solid fa-location-dot me-2 text-accent-gold"></i>
                        Jepara, Jawa Tengah, Indonesia</p>
                    <p class="text-secondary mb-2"><i class="fa-solid fa-phone me-2 text-accent-gold"></i> +62 812 3456
                        7890</p>
                    <p class="text-secondary mb-4"><i class="fa-solid fa-envelope me-2 text-accent-gold"></i>
                        info@teakabadi.com</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"
                            style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i
                                class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"
                            style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"
                            style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;"><i
                                class="fa-brands fa-facebook"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="py-4 border-top border-light text-center">
            <p class="text-secondary small mb-0">&copy; {{ date('Y') }} Teak Abadi Furniture. Crafted with passion.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        window.addEventListener('scroll', function () {
            const nav = document.querySelector('.navbar');
            const scrollBtn = document.getElementById('scrollTop');

            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
                scrollBtn.classList.remove('d-none');
            } else {
                nav.classList.remove('scrolled');
                scrollBtn.classList.add('d-none');
            }
        });
    </script>
    @yield('scripts')
</body>

</html>