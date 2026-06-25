<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MobileHeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMobileHeroSlideController extends Controller
{
    public function index()
    {
        $items = MobileHeroSlide::orderBy('sort_order')->get();

        return view('mdadmin.mobile-hero-slides.index', compact('items'));
    }

    public function create()
    {
        return view('mdadmin.mobile-hero-slides.form', [
            'item' => new MobileHeroSlide(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('mobile-hero-slides', 'public');
        }

        MobileHeroSlide::create($data);

        return redirect()
            ->route('mdadmin.mobile-hero-slides.index')
            ->with('success', 'Mobile hero slide created.');
    }

    public function edit(MobileHeroSlide $mobileHeroSlide)
    {
        return view('mdadmin.mobile-hero-slides.form', [
            'item' => $mobileHeroSlide,
        ]);
    }

    public function update(Request $request, MobileHeroSlide $mobileHeroSlide)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {

            if ($mobileHeroSlide->image &&
                Storage::disk('public')->exists($mobileHeroSlide->image)) {
                Storage::disk('public')->delete($mobileHeroSlide->image);
            }

            $data['image'] = $request->file('image')->store('mobile-hero-slides', 'public');
        }

        $mobileHeroSlide->update($data);

        return redirect()
            ->route('mdadmin.mobile-hero-slides.index')
            ->with('success', 'Mobile hero slide updated.');
    }

    public function destroy(MobileHeroSlide $mobileHeroSlide)
    {
        if ($mobileHeroSlide->image &&
            Storage::disk('public')->exists($mobileHeroSlide->image)) {
            Storage::disk('public')->delete($mobileHeroSlide->image);
        }

        $mobileHeroSlide->delete();

        return back()->with('success', 'Deleted.');
    }

    protected function validateData(Request $request)
    {
        return $request->validate([
            'badge' => ['nullable','string','max:255'],
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'button_text' => ['nullable','string','max:255'],
            'button_link' => ['nullable','string','max:255'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'sort_order' => ['nullable','integer'],
            'active' => ['nullable','boolean'],
        ]);
    }
}
