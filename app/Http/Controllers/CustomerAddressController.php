<?php
namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAddressController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $addresses = Auth::user()->customerAddresses;
        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address_detail' => 'required|string',
            'province_id' => 'required|numeric',
            'city_id' => 'required|numeric',
            'district_id' => 'required|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'boolean',
        ]);

        if ($validated['is_default'] ?? false) {
            Auth::user()->customerAddresses->where('is_default', true)->each->update(['is_default' => false]);
        }

        Auth::user()->customerAddresses->create($validated);

        return redirect()->route('customer-addresses.index')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function edit(CustomerAddress $customerAddress)
    {
        $this->authorize('update', $customerAddress);
        return view('addresses.edit', compact('customerAddress'));
    }

    public function update(Request $request, CustomerAddress $customerAddress)
    {
        $this->authorize('update', $customerAddress);

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address_detail' => 'required|string',
            'province_id' => 'required|numeric',
            'city_id' => 'required|numeric',
            'district_id' => 'required|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'boolean',
        ]);

        if ($validated['is_default'] ?? false) {
            $customerAddress->user->customerAddresses->where('is_default', true)->each->update(['is_default' => false]);
        }

        $customerAddress->update($validated);

        return redirect()->route('customer-addresses.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(CustomerAddress $customerAddress)
    {
        $this->authorize('delete', $customerAddress);
        $customerAddress->delete();

        return redirect()->route('customer-addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }
}
