<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminReviewController extends Controller
{
    public function index()
    {
        $items = DB::table('reviews')->latest('id')->paginate(20);
        return view('mdadmin.reviews.index', compact('items'));
    }

    public function create()
    {
        $item = null;
        $products = DB::table('products')->orderBy('id')->get();
        return view('mdadmin.reviews.form', compact('item', 'products'));
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('reviews')->insert($data);

        return redirect()->route('mdadmin.reviews.index')->with('success', 'Review დაემატა');
    }

    public function edit($id)
    {
        $item = DB::table('reviews')->where('id', $id)->first();
        abort_unless($item, 404);

        $products = DB::table('products')->orderBy('id')->get();

        return view('mdadmin.reviews.form', compact('item', 'products'));
    }

    public function update(Request $request, $id)
    {
        $old = DB::table('reviews')->where('id', $id)->first();
        abort_unless($old, 404);

        $data = $this->data($request, $old);
        $data['updated_at'] = now();

        DB::table('reviews')->where('id', $id)->update($data);

        return redirect()->route('mdadmin.reviews.index')->with('success', 'Review განახლდა');
    }

    public function destroy($id)
    {
        $old = DB::table('reviews')->where('id', $id)->first();

        if ($old && !empty($old->avatar) && str_starts_with($old->avatar, 'storage/reviews/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $old->avatar));
        }

        DB::table('reviews')->where('id', $id)->delete();

        return redirect()->route('mdadmin.reviews.index')->with('success', 'Review წაიშალა');
    }

    private function data(Request $request, $old = null): array
    {
        $request->validate([
            'product_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'avatar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $avatar = $old->avatar ?? null;

        if ($request->hasFile('avatar_file')) {
            if ($old && !empty($old->avatar) && str_starts_with($old->avatar, 'storage/reviews/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $old->avatar));
            }

            $path = $request->file('avatar_file')->store('reviews', 'public');
            $avatar = 'storage/'.$path;
        }

        return [
            'product_id' => $request->product_id,
            'name' => $request->name,
            'city' => $request->city,
            'avatar' => $avatar,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?? 1,
        ];
    }
}
