<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    public function index()
    {
        $items = News::latest('id')->paginate(20);
        return view('mdadmin.news.index', compact('items'));
    }

    public function create()
    {
        $item = null;
        return view('mdadmin.news.form', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('mdadmin.news.index')->with('success', 'ნიუსი დაემატა');
    }

    public function edit($id)
    {
        $item = News::findOrFail($id);
        return view('mdadmin.news.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = News::findOrFail($id);
        $data = $this->validatedData($request, $item->id);

        if ($request->hasFile('image')) {
            if ($item->image && !str_starts_with($item->image, 'http')) {
                Storage::disk('public')->delete($item->image);
            }

            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $item->update($data);

        return redirect()->route('mdadmin.news.index')->with('success', 'ნიუსი განახლდა');
    }

    public function destroy($id)
    {
        $item = News::findOrFail($id);

        if ($item->image && !str_starts_with($item->image, 'http')) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('mdadmin.news.index')->with('success', 'ნიუსი წაიშალა');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_ru' => ['nullable', 'string', 'max:255'],
            'excerpt_en' => ['nullable', 'string'],
            'excerpt_ru' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'content_ru' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'published_at' => ['nullable', 'date'],
        ]);

        $slug = $request->input('slug') ?: Str::slug($request->input('title'));

        if (!$slug) {
            $slug = Str::random(8);
        }

        $baseSlug = $slug;
        $counter = 2;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return [
            'title' => $request->input('title'),
            'slug' => $slug,
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'title_en' => $request->input('title_en'),
            'title_ru' => $request->input('title_ru'),
            'excerpt_en' => $request->input('excerpt_en'),
            'excerpt_ru' => $request->input('excerpt_ru'),
            'content_en' => $request->input('content_en'),
            'content_ru' => $request->input('content_ru'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'published_at' => $request->input('published_at') ?: now(),
        ];
    }
}
