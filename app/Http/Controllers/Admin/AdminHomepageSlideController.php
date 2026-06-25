<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHomepageSlideController extends Controller
{
    public function index()
    {
        $slides = HomepageSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('mdadmin.homepage-slides.index', compact('slides'));
    }

    public function edit(HomepageSlide $slide)
    {
        $products = Product::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('mdadmin.homepage-slides.edit', compact('slide', 'products'));
    }

    public function update(Request $request, HomepageSlide $slide)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',

            'product_1_id' => 'nullable|exists:products,id',
            'product_2_id' => 'nullable|exists:products,id',
            'product_3_id' => 'nullable|exists:products,id',
            'product_4_id' => 'nullable|exists:products,id',

            'popular_massage_product_id' => 'nullable|exists:products,id',
            'popular_tennis_product_id' => 'nullable|exists:products,id',
            'popular_billiard_product_id' => 'nullable|exists:products,id',
            'popular_basketball_product_id' => 'nullable|exists:products,id',
        ]);

        $slide->title = $data['title'] ?? $slide->title;
        $slide->sort_order = $data['sort_order'] ?? 0;
        $slide->is_active = $request->has('is_active');

        $slide->product_1_id = $data['product_1_id'] ?? null;
        $slide->product_2_id = $data['product_2_id'] ?? null;
        $slide->product_3_id = $data['product_3_id'] ?? null;
        $slide->product_4_id = $data['product_4_id'] ?? null;

        $slide->popular_massage_product_id = $data['popular_massage_product_id'] ?? null;
        $slide->popular_tennis_product_id = $data['popular_tennis_product_id'] ?? null;
        $slide->popular_billiard_product_id = $data['popular_billiard_product_id'] ?? null;
        $slide->popular_basketball_product_id = $data['popular_basketball_product_id'] ?? null;

        if ($request->hasFile('image')) {
            if ($slide->image && Storage::disk('public')->exists($slide->image)) {
                Storage::disk('public')->delete($slide->image);
            }

            $slide->image = $request->file('image')->store('homepage-slides', 'public');
        }

        $slide->save();

        return redirect()
            ->route('mdadmin.homepage-slides.index')
            ->with('success', 'Homepage settings updated successfully.');
    }
}
