<?php

namespace App\Http\Controllers;

use App\Models\Territory;
use Illuminate\Http\Request;

class TerritoryController extends Controller
{
    public function index()
    {
        $territories = Territory::latest()->get();

        return view('territories.index', compact('territories'));
    }

    public function create()
    {
        return view('territories.create');
    }

    public function store(Request $request)
    {
        Territory::create([
            'territory_name' => $request->territory_name,
            'division' => $request->division,
            'district' => $request->district,
            'status' => 1,
        ]);

        return redirect()->route('territories.index');
    }

    public function show(Territory $territory)
    {
        return view('territories.show', compact('territory'));
    }

    public function edit(Territory $territory)
    {
        return view('territories.edit', compact('territory'));
    }

    public function update(Request $request, Territory $territory)
    {
        $territory->update([
            'territory_name' => $request->territory_name,
            'division' => $request->division,
            'district' => $request->district,
        ]);

        return redirect()->route('territories.index');
    }

    public function destroy(Territory $territory)
    {
        $territory->delete();

        return redirect()->route('territories.index');
    }
}
