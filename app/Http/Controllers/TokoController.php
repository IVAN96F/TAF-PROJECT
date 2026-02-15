<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class TokoController extends Controller
{
    // --- 1. HALAMAN PUBLIK ---

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::query()->latest();

        if ($request->has('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->has('cari')) {
            $query->where('nama_produk', 'LIKE', '%' . $request->cari . '%');
        }

        $barang = $query->get();
        $cartCount = Cart::where('session_id', Session::getId())->sum('qty');

        return view('depan', [
            'products' => $barang,
            'categories' => $categories,
            'cartCount' => $cartCount
        ]);
    }

    public function tentang()
    {
        $cartCount = Cart::where('session_id', Session::getId())->sum('qty');
        return view('tentang', compact('cartCount'));
    }

    public function detail($id)
    {
        $data = Product::findOrFail($id);
        $cartCount = Cart::where('session_id', Session::getId())->sum('qty');

        // AMBIL PRODUK TERKAIT (Kategori sama, ID berbeda)
        $relatedProducts = Product::where('category_id', $data->category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view('detail', [
            'product' => $data,
            'cartCount' => $cartCount,
            'relatedProducts' => $relatedProducts
        ]);
    }

    // --- 2. HALAMAN ADMIN (DASHBOARD) ---

    public function admin()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        $users = User::where('role', 'user')->get();
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();

        $totalPendapatan = Order::where('status', '!=', 'Batal')->sum('total_harga');
        $totalOrder = Order::count();
        $totalUser = $users->count();

        // ANALISA PRODUK TERLARIS
        $topSelling = OrderItem::select('nama_produk', \DB::raw('SUM(qty) as total_qty'))
            ->groupBy('nama_produk')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        return view('admin', compact('products', 'categories', 'users', 'orders', 'totalPendapatan', 'totalOrder', 'totalUser', 'topSelling'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required',
            'foto' => 'required|image'
        ]);

        $produk = new Product;
        $produk->nama_produk = $request->nama_produk;
        $produk->harga = $request->harga;
        $produk->deskripsi = $request->deskripsi ?? '-';
        $produk->category_id = $request->kategori_id;

        if ($request->hasFile('foto')) {
            $produk->gambar = $request->file('foto')->store('fotos', 'public');
        }
        $produk->save();
        return redirect('/admin')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduk($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin_edit_produk', compact('product', 'categories'));
    }

    public function updateProduk(Request $request, $id)
    {
        $produk = Product::findOrFail($id);
        $produk->nama_produk = $request->nama_produk;
        $produk->harga = $request->harga;
        $produk->deskripsi = $request->deskripsi ?? '-';
        $produk->category_id = $request->kategori_id;

        if ($request->hasFile('foto')) {
            $produk->gambar = $request->file('foto')->store('fotos', 'public');
        }
        $produk->save();
        return redirect('/admin')->with('success', 'Produk berhasil diperbarui!');
    }

    public function hapusProduk($id)
    {
        Product::destroy($id);
        return redirect('/admin')->with('success', 'Produk berhasil dihapus!');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }

    // --- MANAJEMEN KATEGORI ---

    public function simpanKategori(Request $request)
    {
        $request->validate(['nama_kategori' => 'required', 'icon' => 'required']);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'icon' => $request->icon
        ]);

        return redirect()->back()->with('success', 'Kategori baru ditambahkan!');
    }

    public function hapusKategori($id)
    {
        Category::destroy($id);
        return redirect()->back()->with('success', 'Kategori dihapus!');
    }

    // --- 3. LOGIKA KERANJANG (CART) ---

    public function tambahKeranjang(Request $request, $id)
    {
        $sessionId = Session::getId();
        $cek = Cart::where('session_id', $sessionId)->where('product_id', $id)->first();

        if ($cek) {
            $cek->qty = $cek->qty + $request->qty;
            $cek->save();
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'product_id' => $id,
                'qty' => $request->qty
            ]);
        }
        return redirect('/keranjang');
    }

    public function keranjang()
    {
        $sessionId = Session::getId();
        $carts = Cart::where('session_id', $sessionId)->with('product')->get();

        $total = 0;
        foreach ($carts as $c) {
            $total += $c->product->harga * $c->qty;
        }

        return view('keranjang', ['carts' => $carts, 'total' => $total]);
    }

    public function hapusKeranjang($id)
    {
        Cart::destroy($id);
        return redirect()->back();
    }

    // --- 4. LOGIKA CHECKOUT ---

    public function checkout(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|numeric',
            'total_bayar' => 'required|numeric'
        ]);

        $sessionId = Session::getId();
        $carts = Cart::where('session_id', $sessionId)->get();

        if ($carts->isEmpty()) {
            return redirect('/')->with('error', 'Keranjang belanja kosong!');
        }

        $order = Order::create([
            'nama_pembeli' => $request->nama,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'total_harga' => $request->total_bayar,
            'status' => 'Dikemas'
        ]);

        foreach ($carts as $c) {
            OrderItem::create([
                'order_id' => $order->id,
                'nama_produk' => $c->product->nama_produk,
                'qty' => $c->qty,
                'harga_satuan' => $c->product->harga
            ]);
        }

        Cart::where('session_id', $sessionId)->delete();

        return view('sukses', ['order' => $order])->with('success', 'Pesanan berhasil dibuat!');
    }
}