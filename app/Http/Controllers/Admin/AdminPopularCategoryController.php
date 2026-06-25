<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopularCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminPopularCategoryController extends Controller
{
    public function index()
    {
        $categories = PopularCategory::with('product')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.popular-categories.index', compact('categories'));
    }

    public function edit(PopularCategory $popularCategory)
    {
        $products = Product::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.popular-categories.edit', compact('popularCategory', 'products'));
    }

    public function update(Request $request, PopularCategory $popularCategory)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ]);

        $popularCategory->update([
            'title' => $data['title'] ?? $popularCategory->title,
            'product_id' => $data['product_id'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('mdadmin.popular-categories.index')
            ->with('success', 'Popular category updated successfully.');
    }
}
