@extends('layouts.app')

@section('title', 'Tentang Kami - Teak Abadi Furniture')

@section('content')
    <div class="container mt-5 py-5 animate-fade-in-up">
        <div class="row justify-content-center text-center">
            <div class="col-md-8" data-aos="zoom-in">
                <div class="glass-card p-5 rounded-4 shadow-2xl">
                    <div class="mb-4">
                        <img src="https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&w=200&q=80"
                            class="rounded-circle shadow-lg border border-primary border-4 p-1"
                            style="width: 151px; height: 150px; object-fit: cover;" alt="Owner">
                    </div>
                    <h1 class="fw-800 text-gradient mb-3">Visi Modern Store</h1>
                    <p class="lead text-secondary mb-5">
                        "Menghadirkan teknologi dan lifestyle premium ke tangan Anda dengan pengalaman belanja yang elegan
                        dan terpercaya."
                    </p>
                    <div class="row g-4 text-start mb-5">
                        <div class="col-md-6">
                            <div class="glass p-4 rounded-4 h-100">
                                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-gem me-2"></i> Kualitas Terbaik
                                </h5>
                                <p class="small text-secondary mb-0">Hanya produk original dengan standar kualitas tertinggi
                                    yang kami tawarkan kepada pelanggan.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="glass p-4 rounded-4 h-100">
                                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-headset me-2"></i> Layanan 24/7
                                </h5>
                                <p class="small text-secondary mb-0">Tim support kami siaga membantu kebutuhan belanja Anda
                                    kapanpun dan dimanapun.</p>
                            </div>
                        </div>
                    </div>
                    <hr class="border-secondary opacity-25 my-5">
                    <div class="text-secondary">
                        <p class="mb-1 fw-bold text-white">Hubungi Kami:</p>
                        <p class="mb-0">info@modernstore.com</p>
                        <p class="mb-0">Jl. Teknologi No. 404, Cyber City</p>
                    </div>
                    <div class="mt-5">
                        <a href="/" class="btn btn-primary px-5 py-3">Lanjut Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection