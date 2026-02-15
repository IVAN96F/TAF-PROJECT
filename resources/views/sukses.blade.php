@extends('layouts.app')

@section('title', 'Transaksi Sukses - Teak Abadi Furniture')

@section('content')
    <div class="container mt-5 py-5 animate-fade-in-up">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center" data-aos="zoom-in">
                <div class="glass-card p-5 rounded-4 shadow-2xl">
                    <div class="mb-4">
                        <div class="display-1 text-success mb-3">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <h1 class="fw-800 text-gradient mb-2">Terima Kasih!</h1>
                        <p class="text-secondary">Pesanan Anda telah kami terima dan sedang diproses.</p>
                    </div>

                    <div class="glass p-4 rounded-4 text-start mb-5">
                        <h6 class="fw-bold text-primary mb-3">Ringkasan Pesanan #{{ $order->id }}</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Atas Nama:</span>
                            <span class="text-white">{{ $order->nama_pembeli }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Status:</span>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3">{{ $order->status }}</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top border-secondary border-opacity-25 mt-2">
                            <span class="fw-bold">Total Pembayaran:</span>
                            <span class="fw-bold text-primary-gradient">Rp{{ number_format($order->total_harga) }}</span>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <a href="/" class="btn btn-primary py-3">Kembali ke Beranda</a>
                        <button class="btn btn-outline-primary py-3" onclick="window.print()">Cetak Bukti
                            Pembayaran</button>
                    </div>

                    <p class="mt-4 small text-secondary">
                        Kami telah mengirimkan detail pesanan ke nomor <strong>{{ $order->no_hp }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection