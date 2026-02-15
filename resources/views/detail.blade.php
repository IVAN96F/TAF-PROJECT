@extends('layouts.app')

@section('title', $product->nama_produk . ' - Teak Abadi Furniture')

@section('content')
    <div class="container mt-5 py-5 animate-fade-in-up">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/" class="text-secondary text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-white fw-bold">{{ $product->nama_produk }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- GAMBAR -->
            <div class="col-md-6" data-aos="fade-right">
                <div class="glass-card p-2 rounded-4">
                    <img src="{{ asset('storage/' . $product->gambar) }}" class="img-fluid rounded-4 w-100 shadow-2xl"
                        alt="{{ $product->nama_produk }}">
                </div>
            </div>

            <!-- INFO -->
            <div class="col-md-6" data-aos="fade-left">
                <div class="glass-card p-5 rounded-4 h-100">
                    <span class="badge-premium mb-3 d-inline-block">OFFICIAL STORE</span>
                    <h1 class="fw-800 text-gradient mb-2">{{ $product->nama_produk }}</h1>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="text-warning">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <span class="text-white ms-2">4.8</span>
                        </div>
                        <div class="text-secondary">|</div>
                        <div class="text-secondary">{{ $product->sold_count }}+ Terjual</div>
                    </div>

                    <div class="glass p-4 rounded-4 mb-4">
                        <h2 class="product-price fs-1 mb-0">Rp{{ number_format($product->harga, 0, ',', '.') }}</h2>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-white mb-2">Deskripsi Produk</h6>
                        <p class="text-secondary">{{ $product->deskripsi }}</p>
                    </div>

                    <form action="/tambah-keranjang/{{ $product->id }}" method="POST">
                        @csrf
                        <div class="row g-3 align-items-center">
                            <div class="col-auto">
                                <label class="text-secondary small fw-bold d-block mb-1">Jumlah</label>
                                <input type="number" name="qty"
                                    class="form-control glass text-white border-0 text-center fw-bold" value="1" min="1"
                                    style="width: 100px; height: 50px;">
                            </div>
                            <div class="col">
                                <label class="d-block mb-1">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 shadow-lg">
                                    <i class="fa-solid fa-cart-plus me-2"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
                        <div class="d-flex gap-4">
                            <div class="text-center">
                                <i class="fa-solid fa-shield-halved text-primary fs-4 mb-2"></i>
                                <p class="small text-secondary mb-0">Garansi 1 Thn</p>
                            </div>
                            <div class="text-center">
                                <i class="fa-solid fa-truck-fast text-primary fs-4 mb-2"></i>
                                <p class="small text-secondary mb-0">Free Ongkir</p>
                            </div>
                            <div class="text-center">
                                <i class="fa-solid fa-rotate-left text-primary fs-4 mb-2"></i>
                                <p class="small text-secondary mb-0">7 Hari Retur</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RELATED PRODUCTS -->
        @if(!$relatedProducts->isEmpty())
            <div class="mt-5 pt-5" data-aos="fade-up">
                <h3 class="fw-800 text-gradient mb-4">Produk Terkait</h3>
                <div class="row g-4">
                    @foreach($relatedProducts as $rp)
                        <div class="col-6 col-md-3">
                            <a href="/produk/{{ $rp->id }}" class="text-decoration-none">
                                <div class="glass-card p-3 rounded-4 h-100 hover-up border-0">
                                    <img src="{{ asset('storage/' . $rp->gambar) }}"
                                        class="img-fluid rounded-3 mb-3 w-100 shadow-sm" style="height: 180px; object-fit: cover;">
                                    <h6 class="text-white fw-bold text-truncate mb-2">{{ $rp->nama_produk }}</h6>
                                    <div class="text-primary-gradient fw-bold">Rp{{ number_format($rp->harga) }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection