@extends('layouts.app')

@section('title', 'Keranjang Belanja - Teak Abadi Furniture')

@section('content')
    <div class="container mt-5 py-5 animate-fade-in-up">
        <h2 class="fw-800 text-gradient mb-5">Keranjang Belanja</h2>

        <div class="row g-4">
            <!-- LIST ITEM -->
            <div class="col-lg-8">
                <div class="glass-card rounded-4 p-4 mb-4">
                    @if($carts->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa-solid fa-cart-shopping fs-1 text-secondary opacity-25 mb-3"></i>
                            <h4>Keranjang Anda Kosong</h4>
                            <p class="text-secondary">Ayo mulai belanja sekarang!</p>
                            <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-dark align-middle">
                                <thead class="text-secondary small text-uppercase">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th class="text-center">Qty</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($carts as $c)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('storage/' . $c->product->gambar) }}" width="70"
                                                        class="rounded-3 shadow-sm">
                                                    <div class="fw-bold">{{ $c->product->nama_produk }}</div>
                                                </div>
                                            </td>
                                            <td>Rp{{ number_format($c->product->harga) }}</td>
                                            <td class="text-center fw-bold">{{ $c->qty }}</td>
                                            <td class="text-primary-gradient fw-bold">
                                                Rp{{ number_format($c->product->harga * $c->qty) }}</td>
                                            <td class="text-end">
                                                <a href="/hapus-keranjang/{{ $c->id }}"
                                                    class="btn glass text-danger btn-sm rounded-circle"
                                                    style="width:35px; height:35px;"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- SUMMARY & CHECKOUT -->
            <div class="col-lg-4">
                <div class="glass-card rounded-4 p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Total Harga ({{ $carts->sum('qty') }} barang)</span>
                        <span>Rp{{ number_format($total) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pb-4 border-bottom border-secondary border-opacity-25">
                        <span class="text-secondary">Biaya Pengiriman</span>
                        <span class="text-success fw-bold">GRATIS</span>
                    </div>
                    <div class="d-flex justify-content-between mb-5">
                        <h5 class="fw-bold">Total Tagihan</h5>
                        <h5 class="fw-800 text-primary-gradient">Rp{{ number_format($total) }}</h5>
                    </div>

                    @if(!$carts->isEmpty())
                        <h6 class="fw-bold mb-3 mt-4">Informasi Pengiriman</h6>
                        <form action="/checkout" method="POST">
                            @csrf
                            <input type="hidden" name="total_bayar" value="{{ $total }}">
                            <div class="mb-3">
                                <label class="small text-secondary mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control glass text-white border-0 py-2"
                                    value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="small text-secondary mb-1">No. HP / WhatsApp</label>
                                <input type="number" name="no_hp" class="form-control glass text-white border-0 py-2" required
                                    placeholder="08xxxx">
                            </div>
                            <div class="mb-4">
                                <label class="small text-secondary mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control glass text-white border-0 py-2" rows="3"
                                    required></textarea>
                            </div>

                            @auth
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-lg">BAYAR
                                    SEKARANG</button>
                            @else
                                <a href="/login" class="btn btn-outline-primary w-100 py-3 fw-bold rounded-3">LOGIN UNTUK BAYAR</a>
                            @endauth
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection