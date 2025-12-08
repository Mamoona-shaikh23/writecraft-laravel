<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Variety;
use App\Models\Product;
use Illuminate\Http\Request;

class VarietyController extends Controller
{
    public function index()
    {
        $varieties = Variety::with('product')->latest()->get();
        return view('admin.varieties.index', compact('varieties'));
    }

    public function create()
    {
        $products = Product::active()->get();
        return view('admin.varieties.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        Variety::create($validated);

        return redirect()->route('admin.varieties.index')
            ->with('success', 'Variety created successfully!');
    }

    public function show(Variety $variety)
    {
        $variety->load('product');
        return view('admin.varieties.show', compact('variety'));
    }

    public function edit(Variety $variety)
    {
        $products = Product::active()->get();
        return view('admin.varieties.edit', compact('variety', 'products'));
    }

    public function update(Request $request, Variety $variety)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $variety->update($validated);

        return redirect()->route('admin.varieties.index')
            ->with('success', 'Variety updated successfully!');
    }

    public function destroy(Variety $variety)
    {
        $variety->delete();

        return redirect()->route('admin.varieties.index')
            ->with('success', 'Variety deleted successfully!');
    }
}
