<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtherCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminOtherCategoryController extends Controller
{
    public function index()
    {
        $categories = OtherCategory::with(['product', 'mobileProduct'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.other-categories.index', compact('categories'));
    }

    public function edit(OtherCategory $otherCategory)
    {
        $products = Product::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.other-categories.edit', compact('otherCategory', 'products'));
    }

    public function update(Request $request, OtherCategory $otherCategory)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'mobile_product_id' => 'nullable|exists:products,id',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ]);

        $otherCategory->update([
            'title' => $data['title'] ?? $otherCategory->title,
            'product_id' => $data['product_id'] ?? null,
            'mobile_product_id' => $data['mobile_product_id'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('mdadmin.other-categories.index')
            ->with('success', 'Other category updated successfully.');
    }
}
