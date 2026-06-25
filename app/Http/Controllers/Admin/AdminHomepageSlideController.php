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
        $slides = HomepageSlide::orderBy('sort_order')->get();

        return view('mdadmin.homepage-slides.index', compact('slides'));
    }

    public function edit(HomepageSlide $slide)
    {
        $products = Product::orderBy('name')->get();

        return view('mdadmin.homepage-slides.edit', compact('slide', 'products'));
    }

    public function update(Request $request, HomepageSlide $slide)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',

            'product_1_id' => 'nullable|exists:products,id',
            'product_2_id' => 'nullable|exists:products,id',
            'product_3_id' => 'nullable|exists:products,id',
            'product_4_id' => 'nullable|exists:products,id',

            'image' => 'nullable|image|max:5120',
            'mobile_image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($slide->image) {
                Storage::disk('public')->delete($slide->image);
            }

            $data['image'] = $request->file('image')->store('homepage-slides', 'public');
        }

        if ($request->hasFile('mobile_image')) {
            if ($slide->mobile_image) {
                Storage::disk('public')->delete($slide->mobile_image);
            }

            $data['mobile_image'] = $request->file('mobile_image')->store('homepage-slides', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $slide->update($data);

        return redirect()
            ->route('mdadmin.homepage-slides.index')
            ->with('success', 'Homepage slide updated.');
    }
}
