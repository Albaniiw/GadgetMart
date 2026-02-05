<?php
namespace App\Http\Controllers;

use App\Models\ProductReview;
use App\Models\StoreReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function storeProductReview(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
        ]);

        ProductReview::create([
            'product_id' => $validated['product_id'],
            'order_id' => $validated['order_id'],
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
        ]);

        return back()->with('success', 'Review produk berhasil dibuat.');
    }

    public function storeStoreReview(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
        ]);

        StoreReview::create([
            'store_id' => $validated['store_id'],
            'order_id' => $validated['order_id'],
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
        ]);

        return back()->with('success', 'Review toko berhasil dibuat.');
    }
}
