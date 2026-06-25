<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedProduct;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminFeaturedProductController extends Controller
{
    public function index()
    {
        $items = FeaturedProduct::with('product')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.featured-products.index', compact('items'));
    }

    public function edit(FeaturedProduct $featuredProduct)
    {
        $products = Product::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.featured-products.edit', compact('featuredProduct', 'products'));
    }

    public function update(Request $request, FeaturedProduct $featuredProduct)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ]);

        $featuredProduct->update([
            'title' => $data['title'] ?? $featuredProduct->title,
            'product_id' => $data['product_id'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('mdadmin.featured-products.index')
            ->with('success', 'Featured product updated successfully.');
    }
}
