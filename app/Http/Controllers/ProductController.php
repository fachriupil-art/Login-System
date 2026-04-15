<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan Riwayat Stok Seluruh Produk
     */
    public function stockHistory()
    {
        $histories = StockHistory::with('product')->latest()->paginate(20);
        return view('products.stock_history', compact('histories'));
    }

    /**
     * Halaman Detail Stok per Produk (Tambah, Kurang, Riwayat)
     */
    public function stockDetail($id)
    {
        $product   = Product::with('category')->findOrFail($id);
        $histories = StockHistory::where('product_id', $id)->latest()->paginate(20);
        return view('products.stock_detail', compact('product', 'histories'));
    }

    /**
     * Update Stok Manual (Tambah/Kurang) via AJAX/Modal
     */
    public function adjustStock(Request $request, $id)
    {
        $request->validate([
            'type'   => 'required|in:masuk,keluar',
            'amount' => 'required|integer|min:1',
            'note'   => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $stokSebelum = $product->stock;

        if ($request->type == 'masuk') {
            $product->increment('stock', $request->amount);
        } else {
            if ($product->stock < $request->amount) {
                return response()->json(['success' => false, 'message' => 'Stok tidak cukup untuk dikurangi!'], 422);
            }
            $product->decrement('stock', $request->amount);
        }

        $stokSesudah = $product->stock;

        // Default keterangan jika tidak diisi
        $defaultNote = $request->type === 'masuk' 
            ? 'Penambahan stok manual oleh Admin'
            : 'Pengurangan stok manual oleh Admin';

        // Catat Riwayat
        StockHistory::create([
            'product_id'   => $product->id,
            'nama_produk'  => $product->name,
            'status'       => $request->type,
            'jumlah'       => $request->amount,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'keterangan'   => $request->note ?: $defaultNote
        ]);

        return response()->json([
            'success'     => true, 
            'message'     => 'Stok berhasil diperbarui!',
            'new_stock'   => $stokSesudah,
            'before'      => $stokSebelum,
            'keterangan'  => $request->note ?: $defaultNote,
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'name'=>'required',
            'price'=>'required|integer',
            'stock'=>'required|integer',
            'image'=>'nullable|image'
        ]);

        $image = null;
        if($request->hasFile('image')){
            $image = $request->file('image')->store('products','public');
        }

        $product = Product::create([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'image'=>$image
        ]);

        // Catat Riwayat Awal
        StockHistory::create([
            'product_id'   => $product->id,
            'nama_produk'  => $product->name,
            'status'       => 'masuk',
            'jumlah'       => $request->stock,
            'stok_sebelum' => 0,
            'stok_sesudah' => $request->stock,
            'keterangan'   => 'Stok Awal Produk Baru'
        ]);

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $image = $product->image;
        if($request->hasFile('image')){
            $image = $request->file('image')->store('products','public');
        }

        // Jika stok diubah via Edit, kita catat juga perubahannya
        $oldStock = $product->stock;
        $newStock = (int)$request->stock;

        $product->update([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'image'=>$image
        ]);

        if ($oldStock != $newStock) {
            StockHistory::create([
                'product_id'   => $product->id,
                'nama_produk'  => $product->name,
                'status'       => $newStock > $oldStock ? 'masuk' : 'keluar',
                'jumlah'       => abs($newStock - $oldStock),
                'stok_sebelum' => $oldStock,
                'stok_sesudah' => $newStock,
                'keterangan'   => 'Update Stok via Edit Produk'
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk telah berhasil dihapus dari inventaris!');
    }

    public function show(Product $product)
    {
        $product->load('reviews.user');

        $related = Product::with(['category', 'reviews'])
                          ->where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->limit(4)
                          ->get();

        // Cek apakah user sudah pernah rating produk ini (dari order manapun yang selesai)
        $userReview = null;
        $completedOrderWithProduct = null;
        if (auth()->check()) {
            $userReview = \App\Models\Review::where('user_id', auth()->id())
                                             ->where('product_id', $product->id)
                                             ->latest()
                                             ->first();

            // Cari order selesai yang mengandung produk ini dan belum dirating
            $completedOrderWithProduct = \App\Models\Order::where('user_id', auth()->id())
                ->where('status', 'selesai')
                ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
                ->whereDoesntHave('reviews', fn($q) => $q->where('product_id', $product->id))
                ->first();
        }

        return view('orders.show_product', compact('product', 'related', 'userReview', 'completedOrderWithProduct'));
    }
}
