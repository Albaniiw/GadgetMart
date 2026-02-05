<?php
namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller {

    public function __construct() {
        $this->middleware('auth');
    }

    public function index() {
        $stores = Store::all();
        return view('stores.index', compact('stores'));
    }

    public function create() {
        return view('stores.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'required|string',
            'province_id' => 'required|numeric',
            'city_id' => 'required|numeric',
            'district_id' => 'required|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $store = Auth::user()->store->firstOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('stores.show', $store)
            ->with('success', 'Toko berhasil dibuat. Menunggu approval admin.');
    }

    public function show(Store $store) {
        return view('stores.show', compact('store'));
    }

    public function edit(Store $store) {
        $this->authorize('update', $store);
        return view('stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store) {
        $this->authorize('update', $store);

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'required|string',
            'province_id' => 'required|numeric',
            'city_id' => 'required|numeric',
            'district_id' => 'required|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $store->update($validated);

        return redirect()->route('stores.show', $store)
            ->with('success', 'Toko berhasil diperbarui.');
    }

    public function destroy(Store $store) {
        $this->authorize('delete', $store);
        $store->delete();

        return redirect()->route('stores.index')
            ->with('success', 'Toko berhasil dihapus.');
    }
}
