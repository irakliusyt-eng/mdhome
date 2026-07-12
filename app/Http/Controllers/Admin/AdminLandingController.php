<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminLandingController extends Controller
{
    public function index()
    {
        $items = LandingPage::with('product')->latest('id')->paginate(20);
        return view('mdadmin.landings.index', compact('items'));
    }

    public function create()
    {
        return view('mdadmin.landings.form', [
            'item' => new LandingPage(),
            'products' => Product::where('is_active', 1)->latest('id')->get(),
            'reviews' => Review::where('is_active', 1)->orderBy('sort_order')->orderByDesc('id')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);

        if ($request->hasFile('hero_image_file')) {
            $data['hero_image'] = $request->file('hero_image_file')->store('landings', 'public');
        }

        LandingPage::create($data);

        return redirect()->route('mdadmin.landings.index')->with('success', 'ლენდინგი შეიქმნა');
    }

    public function edit(LandingPage $landing)
    {
        return view('mdadmin.landings.form', [
            'item' => $landing,
            'products' => Product::where('is_active', 1)->latest('id')->get(),
            'reviews' => Review::where('is_active', 1)->orderBy('sort_order')->orderByDesc('id')->get(),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, LandingPage $landing)
    {
        $data = $this->data($request, $landing->id);

        if ($request->hasFile('hero_image_file')) {
            if ($landing->hero_image && !str_starts_with($landing->hero_image, 'http')) {
                Storage::disk('public')->delete($landing->hero_image);
            }

            $data['hero_image'] = $request->file('hero_image_file')->store('landings', 'public');
        }

        $landing->update($data);

        return redirect()->route('mdadmin.landings.index')->with('success', 'ლენდინგი განახლდა');
    }

    public function destroy(LandingPage $landing)
    {
        if ($landing->hero_image && !str_starts_with($landing->hero_image, 'http')) {
            Storage::disk('public')->delete($landing->hero_image);
        }

        $landing->delete();

        return redirect()->route('mdadmin.landings.index')->with('success', 'ლენდინგი წაიშალა');
    }

    private function data(Request $request, ?int $ignoreId = null): array
    {
        $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'template' => ['nullable', 'string', 'max:255'],
            'kicker' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'string'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'badge_1' => ['nullable', 'string', 'max:255'],
            'badge_2' => ['nullable', 'string', 'max:255'],
            'badge_3' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'lead_form_title' => ['nullable', 'string', 'max:255'],
            'lead_form_description' => ['nullable', 'string', 'max:1000'],
            'lead_form_button_text' => ['nullable', 'string', 'max:255'],
            'lead_form_success_text' => ['nullable', 'string', 'max:500'],
            'reviews_title' => ['nullable', 'string', 'max:255'],
            'reviews_count' => ['nullable', 'integer', 'min:1', 'max:12'],
            'reviews_source' => ['nullable', 'in:auto,manual'],
            'reviews_manual_ids' => ['nullable', 'array'],
            'reviews_manual_ids.*' => ['integer', 'exists:reviews,id'],
        ]);

        $slug = $request->slug ?: Str::slug($request->title);
        if (!$slug) $slug = Str::random(8);

        $base = $slug;
        $i = 2;

        while (
            LandingPage::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return [
            'product_id' => $request->product_id ?: null,
            'title' => $request->title,
            'slug' => $slug,
            'template' => $request->template ?: 'premium',
            'kicker' => $request->kicker,
            'subtitle' => $request->subtitle,
            'hero_image' => $request->hero_image,
            'badge_1' => $request->badge_1,
            'badge_2' => $request->badge_2,
            'badge_3' => $request->badge_3,
            'cta_text' => $request->cta_text ?: 'შეკვეთა',
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?: 0,
            'lead_form_enabled' => $request->boolean('lead_form_enabled'),
            'lead_form_title' => $request->lead_form_title,
            'lead_form_description' => $request->lead_form_description,
            'lead_form_button_text' => $request->lead_form_button_text,
            'lead_form_success_text' => $request->lead_form_success_text,
            'reviews_enabled' => $request->boolean('reviews_enabled'),
            'reviews_title' => $request->reviews_title,
            'reviews_count' => $request->reviews_count ?: 6,
            'reviews_source' => $request->reviews_source === 'manual' ? 'manual' : 'auto',
            'reviews_manual_ids' => $request->reviews_source === 'manual'
                ? array_values(array_map('intval', $request->input('reviews_manual_ids', [])))
                : [],
        ];
    }
}
