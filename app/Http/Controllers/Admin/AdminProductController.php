<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort_order')->latest()->paginate(20);

        return view('mdadmin.products.index', compact('products'));
    }

    public function create()
    {
        return view('mdadmin.products.form', [
            'product' => new Product(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('products', 'public');
        }

        $gallery = [];
        $manualGallery = $this->makeArray($request->gallery);

        if (!empty($manualGallery)) {
            $gallery = array_values(array_unique(array_merge($gallery, $manualGallery)));
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $galleryFile) {
                if ($galleryFile) {
                    $gallery[] = $galleryFile->store('products/gallery', 'public');
                }
            }
        }

        $data['gallery'] = $gallery;
        $data['specs'] = $this->makeSpecs($request->specs);

        Product::create($data);

        return redirect()->route('mdadmin.products.index')->with('success', 'პროდუქტი წარმატებით დაემატა');
    }

    public function edit(Product $product)
    {
        return view('mdadmin.products.form', [
            'product' => $product,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validatedData($request);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        if ($request->hasFile('image_file')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image_file')->store('products', 'public');
        }

        $gallery = $this->makeArray($request->gallery);

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $galleryFile) {
                if ($galleryFile) {
                    $gallery[] = $galleryFile->store('products/gallery', 'public');
                }
            }
        }

        $data['gallery'] = $gallery;
        $data['specs'] = $this->makeSpecs($request->specs);

        $product->update($data);

        return redirect()->route('mdadmin.products.index')->with('success', 'პროდუქტი წარმატებით განახლდა');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('mdadmin.products.index')->with('success', 'პროდუქტი წაიშალა');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category_key' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:255'],
            'monthly_price' => ['nullable', 'string', 'max:255'],
            'tbc_monthly' => ['nullable', 'string', 'max:255'],
            'bog_monthly' => ['nullable', 'string', 'max:255'],
            'credo_monthly' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image' => ['nullable', 'string'],
            'gallery' => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'specs' => ['nullable', 'string'],
            'is_featured' => ['nullable'],
            'is_active' => ['nullable'],
            'sort_order' => ['nullable', 'integer'],
            'landing_template' => ['nullable', 'string', 'max:255'],
            'landing_title' => ['nullable', 'string', 'max:255'],
            'landing_subtitle' => ['nullable', 'string'],
            'landing_hero_image' => ['nullable', 'string'],
            'landing_cta_text' => ['nullable', 'string', 'max:255'],
            'landing_badge_1' => ['nullable', 'string', 'max:255'],
            'landing_badge_2' => ['nullable', 'string', 'max:255'],
            'landing_badge_3' => ['nullable', 'string', 'max:255'],
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'landing_enabled' => $request->boolean('landing_enabled'),
        ];
    }

    private function makeArray(?string $value): array
    {
        if (!$value) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->toArray();
    }

    private function makeSpecs(?string $value): array
    {
        if (!$value) {
            return [];
        }

        $specs = [];

        foreach (preg_split('/\r\n|\r|\n/', $value) as $line) {
            $line = trim($line);

            if (!$line) {
                continue;
            }

            if (str_contains($line, ':')) {
                [$key, $val] = explode(':', $line, 2);
                $specs[trim($key)] = trim($val);
            } else {
                $specs[] = $line;
            }
        }

        return $specs;
    }
}
