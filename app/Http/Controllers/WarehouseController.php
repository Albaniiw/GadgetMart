<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        return view('warehouses.index', [
            'warehouses' => Warehouse::all()
        ]);
    }

    public function create()
    {
        return view('warehouses.create');
    }

    public function store(Request $request)
    {
        Warehouse::create($request->only([
            'name',
            'type',
            'address',
            'province_id',
            'city_id',
            'district_id',
            'latitude',
            'longitude'
        ]));

        return redirect()->route('warehouses.index');
    }

    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $warehouse->update($request->only([
            'name',
            'type',
            'address',
            'province_id',
            'city_id',
            'district_id',
            'latitude',
            'longitude'
        ]));

        return redirect()->route('warehouses.index');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return back();
    }
}

