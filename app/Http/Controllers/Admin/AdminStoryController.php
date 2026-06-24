<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminStoryController extends Controller
{
    private string $table = 'stories';

    public function index()
    {
        $items = DB::table($this->table)->latest('id')->paginate(20);
        return view('mdadmin.stories.index', compact('items'));
    }

    public function create()
    {
        $item = null;
        return view('mdadmin.stories.form', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        DB::table($this->table)->insert($data);

        return redirect()->route('mdadmin.stories.index')->with('success', 'Story დაემატა');
    }

    public function edit($id)
    {
        $item = DB::table($this->table)->where('id', $id)->first();
        abort_unless($item, 404);

        return view('mdadmin.stories.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $old = DB::table($this->table)->where('id', $id)->first();
        abort_unless($old, 404);

        $data = $this->data($request, $old);

        DB::table($this->table)->where('id', $id)->update($data);

        return redirect()->route('mdadmin.stories.index')->with('success', 'Story განახლდა');
    }

    public function destroy($id)
    {
        $old = DB::table($this->table)->where('id', $id)->first();

        if ($old && !empty($old->image) && str_starts_with($old->image, 'stories/')) {
            Storage::disk('public')->delete($old->image);
        }

        DB::table($this->table)->where('id', $id)->delete();

        return redirect()->route('mdadmin.stories.index')->with('success', 'Story წაიშალა');
    }

    private function data(Request $request, $old = null): array
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $cols = Schema::getColumnListing($this->table);
        $data = [];

        foreach (['title','subtitle','button_text','button_url','sort_order'] as $field) {
            if (in_array($field, $cols)) {
                $data[$field] = $request->input($field);
            }
        }

        if (in_array('image', $cols)) {
            $data['image'] = $old->image ?? null;

            if ($request->hasFile('image_file')) {
                if ($old && !empty($old->image) && str_starts_with($old->image, 'stories/')) {
                    Storage::disk('public')->delete($old->image);
                }

                $data['image'] = $request->file('image_file')->store('stories', 'public');
            }

            if ($data['image'] && !str_starts_with($data['image'], 'http')) {
                $data['image'] = 'storage/'.$data['image'];
            }
        }

        if (in_array('is_active', $cols)) {
            $data['is_active'] = $request->boolean('is_active');
        }

        if (in_array('updated_at', $cols)) {
            $data['updated_at'] = now();
        }

        if (in_array('created_at', $cols) && !$old) {
            $data['created_at'] = now();
        }

        return $data;
    }
}
