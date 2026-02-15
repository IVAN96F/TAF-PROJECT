@extends('layouts.admin_layout')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Edit Produk</h5>
                    </div>
                    <div class="card-body">
                        <form action="/admin/produk/update/{{ $product->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control"
                                    value="{{ $product->nama_produk }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="{{ $product->harga }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"
                                    rows="4">{{ $product->deskripsi }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Foto Produk (Kosongkan jika tidak diganti)</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <div class="mt-2">
                                    <small class="text-muted">Foto saat ini:</small><br>
                                    <img src="{{ asset('storage/' . $product->gambar) }}" width="100"
                                        class="rounded border mt-1">
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="/admin" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary px-4">Update Produk</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection