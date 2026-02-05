<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Product::with(['category','store'])->get()
        ]);
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::all(),
            'stores' => Store::all()
        ]);
    }

    public function store(Request $request)
    {
        Product::create($request->only([
            'store_id',
            'category_id',
            'name',
            'description',
            'price',
            'stock',
            'weight'
        ]));

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::all(),
            'stores' => Store::all()
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->only([
            'store_id',
            'category_id',
            'name',
            'description',
            'price',
            'stock',
            'weight',
            'is_approved'
        ]));

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back();
    }
}
