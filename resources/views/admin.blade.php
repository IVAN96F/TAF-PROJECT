@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid animate-fade-in-up">
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-800 text-gradient mb-0">Dashboard Overview</h2>
                <p class="text-secondary">Selamat datang kembali, {{ Auth::user()->name }}!</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn glass text-white" onclick="window.location.reload()"><i
                        class="fa-solid fa-sync"></i></button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahProduk"><i
                        class="fa-solid fa-plus me-2"></i>Produk Baru</button>
            </div>
        </div>

        <!-- STATS -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-card p-4 rounded-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-secondary text-uppercase fw-bold">Total Pendapatan</small>
                            <h3 class="fw-800 mb-0 mt-2">Rp{{ number_format($totalPendapatan) }}</h3>
                        </div>
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3 text-primary">
                            <i class="fa-solid fa-wallet fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 rounded-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-secondary text-uppercase fw-bold">Total Pesanan</small>
                            <h3 class="fw-800 mb-0 mt-2">{{ $totalOrder }}</h3>
                        </div>
                        <div class="p-3 bg-success bg-opacity-10 rounded-3 text-success">
                            <i class="fa-solid fa-bag-shopping fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 rounded-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-secondary text-uppercase fw-bold">Pelanggan Aktif</small>
                            <h3 class="fw-800 mb-0 mt-2">{{ $totalUser }}</h3>
                        </div>
                        <div class="p-3 bg-warning bg-opacity-10 rounded-3 text-warning">
                            <i class="fa-solid fa-users fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert glass border-success text-success mb-4 animate-fade-in-up">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- TABS SECTION -->
        <div class="glass-card rounded-4">
            <div class="p-4 border-bottom border-secondary border-opacity-25">
                <ul class="nav nav-pills gap-3" id="adminTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-3 px-4 py-2" data-bs-toggle="tab"
                            data-bs-target="#stats_tab"><i class="fa-solid fa-chart-line me-2"></i>Statistik</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 py-2" data-bs-toggle="tab" data-bs-target="#orders"><i
                                class="fa-solid fa-cart-list me-2"></i>Pesanan</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 py-2" data-bs-toggle="tab" data-bs-target="#products"><i
                                class="fa-solid fa-box me-2"></i>Produk</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 py-2" data-bs-toggle="tab" data-bs-target="#categories"><i
                                class="fa-solid fa-tags me-2"></i>Kategori</button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4">
                <div class="tab-content">
                    <!-- STATISTIK -->
                    <div class="tab-pane fade show active" id="stats_tab">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-4">5 Produk Terlaris</h5>
                                <div class="table-responsive">
                                    <table class="table table-dark align-middle">
                                        <thead class="text-secondary small text-uppercase">
                                            <tr>
                                                <th>Produk</th>
                                                <th class="text-end">Jumlah Terjual</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($topSelling as $ts)
                                            <tr>
                                                <td>{{ $ts->nama_produk }}</td>
                                                <td class="text-end fw-bold text-primary-gradient">{{ $ts->total_qty }} Item</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>
                                <div class="glass p-4 rounded-4">
                                    <p class="text-secondary mb-0 small">Belum ada aktivitas baru tercatat hari ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ORDERS -->
                    <div class="tab-pane fade" id="orders">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle">
                                <thead class="text-secondary small text-uppercase">
                                    <tr>
                                        <th class="py-3">ID</th>
                                        <th class="py-3">Pelanggan</th>
                                        <th class="py-3">Total</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $o)
                                        <tr>
                                            <td class="fw-bold">#{{ $o->id }}</td>
                                            <td>
                                                <div class="fw-bold">{{ $o->nama_pembeli }}</div>
                                                <small class="text-secondary">{{ $o->no_hp }}</small><br>
                                                <div class="mt-1">
                                                    @foreach($o->items as $item)
                                                        <span class="badge glass text-secondary border-0 small"
                                                            style="font-size: 0.65rem;">{{ $item->qty }}x
                                                            {{ $item->nama_produk }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td>Rp{{ number_format($o->total_harga) }}</td>
                                            <td>
                                                <span class="badge rounded-pill bg-opacity-10 py-2 px-3 
                                                                @if($o->status == 'Dikemas') bg-warning text-warning
                                                                @elseif($o->status == 'Dikirim') bg-primary text-primary
                                                                @elseif($o->status == 'Selesai') bg-success text-success
                                                                @else bg-secondary text-secondary @endif">
                                                    {{ $o->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <form action="/admin/order/{{ $o->id }}" method="POST" class="d-flex gap-2">
                                                    @csrf
                                                    <select name="status"
                                                        class="form-select form-select-sm glass text-white border-0 py-1"
                                                        style="width: 120px;">
                                                        <option value="Dikemas" {{ $o->status == 'Dikemas' ? 'selected' : '' }}>
                                                            Dikemas</option>
                                                        <option value="Dikirim" {{ $o->status == 'Dikirim' ? 'selected' : '' }}>
                                                            Dikirim</option>
                                                        <option value="Selesai" {{ $o->status == 'Selesai' ? 'selected' : '' }}>
                                                            Selesai</option>
                                                        <option value="Batal" {{ $o->status == 'Batal' ? 'selected' : '' }}>Batal
                                                        </option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3"><i
                                                            class="fa-solid fa-check"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- PRODUCTS -->
                    <div class="tab-pane fade" id="products">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle">
                                <thead class="text-secondary small text-uppercase">
                                    <tr>
                                        <th class="py-3">Produk</th>
                                        <th class="py-3">Kategori</th>
                                        <th class="py-3">Harga</th>
                                        <th class="py-3 text-end">Kelola</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $p)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('storage/' . $p->gambar) }}" width="45" height="45"
                                                        class="rounded-3 object-fit-cover shadow-sm">
                                                    <div class="fw-bold">{{ $p->nama_produk }}</div>
                                                </div>
                                            </td>
                                            <td><span
                                                    class="badge glass text-secondary border-0">{{ $p->category->nama_kategori ?? '-' }}</span>
                                            </td>
                                            <td class="fw-bold text-primary-gradient">Rp{{ number_format($p->harga) }}</td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="/admin/produk/edit/{{ $p->id }}"
                                                        class="btn glass text-primary btn-sm rounded-3"><i
                                                            class="fa-solid fa-edit"></i></a>
                                                    <a href="/admin/produk/hapus/{{ $p->id }}"
                                                        class="btn glass text-danger btn-sm rounded-3"
                                                        onclick="return confirm('Hapus produk ini?')"><i
                                                            class="fa-solid fa-trash"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- CATEGORIES -->
                    <div class="tab-pane fade" id="categories">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="glass p-4 rounded-4">
                                    <h6 class="fw-bold mb-3">Tambah Kategori</h6>
                                    <form action="/admin/kategori" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="small text-secondary mb-1">Nama Kategori</label>
                                            <input type="text" name="nama_kategori"
                                                class="form-control glass text-white border-0" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-secondary mb-1">Ikon (FontAwesome)</label>
                                            <input type="text" name="icon" class="form-control glass text-white border-0"
                                                placeholder="fa-shirt" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-2">Tambah</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-dark table-hover align-middle">
                                    <thead class="text-secondary small text-uppercase">
                                        <tr>
                                            <th>Ikon</th>
                                            <th>Nama</th>
                                            <th>Produk</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $cat)
                                            <tr>
                                                <td class="fs-5 text-secondary"><i class="fa-solid {{ $cat->icon }}"></i></td>
                                                <td class="fw-bold">{{ $cat->nama_kategori }}</td>
                                                <td><span
                                                        class="badge bg-primary bg-opacity-10 text-primary">{{ $cat->products->count() }}
                                                        Items</span></td>
                                                <td class="text-end">
                                                    <a href="/admin/hapus-kategori/{{ $cat->id }}"
                                                        class="btn glass text-danger btn-sm rounded-3"
                                                        onclick="return confirm('Hapus kategori?')"><i
                                                            class="fa-solid fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass border-0 rounded-4">
                <div class="modal-header border-secondary border-opacity-25 py-4 px-4 text-white">
                    <h5 class="fw-800 text-gradient mb-0">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="/simpan-barang" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="small text-secondary mb-1">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control glass text-white border-0 py-2"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary mb-1">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control glass text-white border-0 py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary mb-1">Kategori</label>
                            <select name="kategori_id" class="form-select glass text-white border-0 py-2" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary mb-1">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control glass text-white border-0 py-2"
                                rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary mb-1">Foto Produk</label>
                            <input type="file" name="foto" class="form-control glass text-white border-0 py-2"
                                accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn glass text-white px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-5">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <style>
        .nav-pills .nav-link {
            color: var(--text-secondary);
            background: transparent;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .nav-pills .nav-link.active {
            background: var(--primary) !important;
            color: white !important;
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .nav-pills .nav-link:hover:not(.active) {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .table-dark {
            background: transparent !important;
        }

        .table-hover tbody tr:hover {
            background: rgba(255, 255, 255, 0.02) !important;
        }

        .table td,
        .table th {
            border-color: rgba(255, 255, 255, 0.05) !important;
        }

        .form-select option {
            background: var(--bg-card);
        }
    </style>
@endsection