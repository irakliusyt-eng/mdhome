<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);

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

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        Product::create($data);

        return redirect()->route('mdadmin.products.index')->with('success', 'პროდუქტი დაემატა');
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

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product->update($data);

        return redirect()->route('mdadmin.products.index')->with('success', 'პროდუქტი განახლდა');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:255'],
            'monthly_price' => ['nullable', 'string', 'max:255'],
            'tbc_monthly' => ['nullable', 'string', 'max:255'],
            'bog_monthly' => ['nullable', 'string', 'max:255'],
            'credo_monthly' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['nullable'],
            'is_active' => ['nullable'],
            'sort_order' => ['nullable', 'integer'],
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
