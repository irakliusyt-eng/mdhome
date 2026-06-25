@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $item ? 'Story Edit' : 'New Story' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.stories.index') }}">← უკან</a>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ $item ? route('mdadmin.stories.update', $item->id) : route('mdadmin.stories.store') }}">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="grid">
        <div>
            <label>Story სათაური</label>
            <input name="title" value="{{ old('title', $item->title ?? '') }}" required>
        </div>

        <div>
            <label>ქვეტექსტი / ფასი</label>
            <input name="subtitle" value="{{ old('subtitle', $item->subtitle ?? '') }}" placeholder="79₾/თვეში">
        </div>

        <div>
            <label>ღილაკის ტექსტი</label>
            <input name="button_text" value="{{ old('button_text', $item->button_text ?? '') }}" placeholder="ნახე პროდუქტი">
        </div>

        <div>
            <label>ღილაკის ლინკი</label>
            <input name="button_url" value="{{ old('button_url', $item->button_url ?? '') }}" placeholder="/product/x6-pro">
        </div>

        <div>
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 1) }}">
        </div>

        <div>
            <label>Story ფოტო</label>
            <input type="file" name="image_file" accept="image/*">
        </div>
    </div>

    @if($item && !empty($item->image))
        <div style="margin-top:18px">
            <label>Current Image</label>
            <div style="margin-top:10px">
                <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset($item->image) }}" style="width:180px;height:120px;object-fit:cover;border-radius:18px;">
            </div>
        </div>
    @endif

    <label style="display:flex;gap:8px;margin-top:18px;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
        Active
    </label>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
