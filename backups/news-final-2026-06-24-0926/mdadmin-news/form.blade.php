@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $item ? 'News Edit' : 'New News' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.news.index') }}">← უკან</a>
</div>

<form method="POST" action="{{ $item ? route('mdadmin.news.update', $item->id) : route('mdadmin.news.store') }}">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="grid">
        <div>
            <label>სათაური</label>
            <input name="title" value="{{ old('title', $item->title ?? '') }}" required>
        </div>
        <div>
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $item->slug ?? '') }}">
        </div>
    </div>

    <div style="margin-top:18px">
        <label>მოკლე ტექსტი</label>
        <textarea name="short_description" rows="4">{{ old('short_description', $item->short_description ?? $item->excerpt ?? '') }}</textarea>
    </div>

    <div style="margin-top:18px">
        <label>სრული ტექსტი</label>
        <textarea name="description" rows="8">{{ old('description', $item->description ?? $item->content ?? '') }}</textarea>
    </div>

    <label style="display:flex;gap:8px;margin-top:18px;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
        Active
    </label>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
