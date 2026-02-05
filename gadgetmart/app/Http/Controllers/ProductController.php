<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $products = Product::with('store', 'category')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Seller hanya melihat produk mereka
            $store = $user->store;
            $products = Product::where('store_id', $store->id)
                ->with('category')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $user = Auth::user();

        // Seller ambil store mereka, admin pilih store
        if ($user->role === 'seller') {
            $stores = $user->store ? [$user->store] : [];
        } else {
            $stores = Store::orderBy('store_name')->get();
        }

        return view('products.create', compact('categories', 'stores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0.1',
        ]);

        // Seller hanya bisa add produk ke toko mereka
        if (Auth::user()->role === 'seller') {
            $store = Auth::user()->store;
            if (!$store || $store->id != $validated['store_id']) {
                return back()->with('error', 'Anda tidak berhak menambah produk di toko lain!');
            }
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // Seller hanya bisa edit produk mereka
        if (Auth::user()->role === 'seller' && Auth::user()->store->id != $product->store_id) {
            return back()->with('error', 'Anda tidak berhak mengubah produk ini!');
        }

        $categories = Category::orderBy('name')->get();
        $user = Auth::user();

        if ($user->role === 'seller') {
            $stores = [$user->store];
        } else {
            $stores = Store::orderBy('store_name')->get();
        }

        return view('products.edit', compact('product', 'categories', 'stores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Seller hanya bisa edit produk mereka
        if (Auth::user()->role === 'seller' && Auth::user()->store->id != $product->store_id) {
            return back()->with('error', 'Anda tidak berhak mengubah produk ini!');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0.1',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Seller hanya bisa delete produk mereka
        if (Auth::user()->role === 'seller' && Auth::user()->store->id != $product->store_id) {
            return back()->with('error', 'Anda tidak berhak menghapus produk ini!');
        }

        if ($product->orderItems()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus produk yang sudah dipesan!');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
