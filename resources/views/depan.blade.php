@extends('layouts.app')

@section('title', 'Modern Store - Home')

@section('content')
    <div class="container mt-5">
        <!-- HERO SLIDER -->
        <div id="heroSlider" class="carousel slide carousel-fade mb-5" data-bs-ride="carousel" data-aos="fade-up">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner rounded-4 shadow-lg overflow-hidden border border-light">
                <div class="carousel-item active" style="height: 450px;">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=2070&auto=format&fit=crop"
                        class="d-block w-100 h-100" style="object-fit: cover;" alt="Premium furniture">
                    <div class="carousel-caption d-none d-md-block text-start p-5 bg-dark bg-opacity-25 rounded-4"
                        style="bottom: 10%; margin-left: 5%;">
                        <h1 class="display-3 fw-800 text-white mb-2" data-aos="fade-right">Premium Teak Collection</h1>
                        <p class="lead text-white mb-4" data-aos="fade-right" data-aos-delay="100">Kualitas jati terbaik
                            untuk estetika hunian Anda.</p>
                        <a href="#products" class="btn btn-primary px-5 py-3 rounded-pill shadow-lg">Lihat Koleksi</a>
                    </div>
                </div>
                <div class="carousel-item" style="height: 450px;">
                    <img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=2070&auto=format&fit=crop"
                        class="d-block w-100 h-100" style="object-fit: cover;" alt="Modern design">
                    <div class="carousel-caption d-none d-md-block text-start p-5 bg-dark bg-opacity-25 rounded-4"
                        style="bottom: 10%; margin-left: 5%;">
                        <h1 class="display-3 fw-800 text-white mb-2">Modern Living Space</h1>
                        <p class="lead text-white mb-4">Desain fungsional dengan sentuhan kemewahan kayu jati.</p>
                    </div>
                </div>
                <div class="carousel-item" style="height: 450px;">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=2158&auto=format&fit=crop"
                        class="d-block w-100 h-100" style="object-fit: cover;" alt="Timeless craftsmanship">
                    <div class="carousel-caption d-none d-md-block text-start p-5 bg-dark bg-opacity-25 rounded-4"
                        style="bottom: 10%; margin-left: 5%;">
                        <h1 class="display-3 fw-800 text-white mb-2">Timeless Furniture</h1>
                        <p class="lead text-white mb-4">Investasi keindahan jangka panjang untuk keluarga.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon shadow"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon shadow"></span>
            </button>
        </div>

        <!-- KATEGORI -->
        <div class="mb-5" data-aos="fade-up">
            <h3 class="fw-800 text-gradient mb-4">Kategori Populer</h3>
            <div class="d-flex gap-4 overflow-auto pb-3 custom-scrollbar">
                <a href="/" class="glass-card p-4 rounded-4 text-center text-decoration-none min-w-150"
                    style="min-width: 140px; border-color: var(--accent-gold);">
                    <div class="fs-2 mb-2" style="color: var(--accent-gold);"><i class="fa-solid fa-border-all"></i></div>
                    <div class="fw-bold" style="color: var(--accent-gold);">Semua</div>
                </a>
                @foreach($categories as $cat)
                    <a href="/?kategori={{ $cat->id }}"
                        class="glass-card p-4 rounded-4 text-center text-decoration-none min-w-150" style="min-width: 140px;">
                        <div class="fs-2 mb-2 text-primary opacity-50"><i class="fa-solid {{ $cat->icon }}"></i></div>
                        <div class="fw-bold text-secondary">{{ $cat->nama_kategori }}</div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- SEARCH & FILTER INFO -->
        @if(request('cari'))
            <div class="alert glass border-primary mb-4 animate-fade-in-up">
                <i class="fa-solid fa-magnifying-glass me-2 text-primary"></i>
                Menampilkan hasil pencarian untuk: <strong>"{{ request('cari') }}"</strong>
                <a href="/" class="float-end text-white"><i class="fa-solid fa-xmark"></i></a>
            </div>
        @endif

        <!-- PRODUK GRID -->
        <div id="products" class="row g-4 pt-4">
            <div class="col-12 mb-2" data-aos="fade-up">
                <h3 class="fw-800 text-gradient">Koleksi Terbaru</h3>
            </div>

            @foreach($products as $item)
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                    <div class="card card-product glass-card border-0">
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top"
                                alt="{{ $item->nama_produk }}">
                            <div class="position-absolute top-0 end-0 p-3">
                                <span class="badge-premium">PREMIUM</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-truncate mb-1">{{ $item->nama_produk }}</h5>
                            <p class="text-secondary small mb-3 text-truncate">{{ $item->deskripsi }}</p>
                            <div class="mb-3">
                                <span class="product-price fs-5">Rp{{ number_format($item->harga) }}</span>
                                <div class="text-secondary small mt-1"><i class="fa-solid fa-star text-warning me-1"></i> 4.8 |
                                    {{ $item->sold_count }}+ Terjual
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="/produk/{{ $item->id }}" class="btn btn-primary w-100 py-2 rounded-3 shadow-lg">
                                    Detail <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if($products->isEmpty())
                <div class="col-12 text-center py-5">
                    <div class="glass-card p-5 rounded-4">
                        <i class="fa-solid fa-box-open fs-1 text-secondary mb-3"></i>
                        <h4>Produk tidak ditemukan</h4>
                        <p class="text-secondary">Coba gunakan kata kunci lain atau hapus filter.</p>
                        <a href="/" class="btn btn-outline-primary">Lihat Semua Produk</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection