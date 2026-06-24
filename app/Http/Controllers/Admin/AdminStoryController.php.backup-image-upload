<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        DB::table($this->table)->insert($this->data($request));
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
        DB::table($this->table)->where('id', $id)->update($this->data($request));
        return redirect()->route('mdadmin.stories.index')->with('success', 'Story განახლდა');
    }

    public function destroy($id)
    {
        DB::table($this->table)->where('id', $id)->delete();
        return redirect()->route('mdadmin.stories.index')->with('success', 'Story წაიშალა');
    }

    private function data(Request $request): array
    {
        $cols = Schema::getColumnListing($this->table);
        $data = [];

        foreach (['title','slug','excerpt','short_description','description','content','image','sort_order'] as $field) {
            if (in_array($field, $cols)) $data[$field] = $request->input($field);
        }

        if (in_array('slug', $cols) && empty($data['slug'])) $data['slug'] = Str::slug($request->title);
        if (in_array('is_active', $cols)) $data['is_active'] = $request->boolean('is_active');
        if (in_array('updated_at', $cols)) $data['updated_at'] = now();
        if (in_array('created_at', $cols) && !$request->route('id')) $data['created_at'] = now();

        return $data;
    }
}
