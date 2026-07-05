@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $item ? 'News Edit' : 'New News' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.news.index') }}">← უკან</a>
</div>

@if ($errors->any())
    <div class="alert" style="background:#2a1010;color:#ffb3b3;border:1px solid #7f1d1d;">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ $item ? route('mdadmin.news.update', $item->id) : route('mdadmin.news.store') }}">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="grid">
        <div>
            <label>სათაური (ქართული)</label>
            <input name="title" value="{{ old('title', $item->title ?? '') }}" required>
        </div>
        <div>
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $item->slug ?? '') }}" placeholder="ცარიელი დატოვე და ავტომატურად შეიქმნება">
        </div>
    </div>

    <div class="grid" style="margin-top:12px">
        <div>
            <label>Title (English)</label>
            <input name="title_en" value="{{ old('title_en', $item->title_en ?? '') }}" placeholder="ცარიელი დატოვე და ქართული გამოჩნდება">
        </div>
        <div>
            <label>Заголовок (Русский)</label>
            <input name="title_ru" value="{{ old('title_ru', $item->title_ru ?? '') }}" placeholder="ცარიელი დატოვე და ქართული გამოჩნდება">
        </div>
    </div>

    <div style="margin-top:18px">
        <label>ფოტო</label>
        <input type="file" name="image" accept="image/*">
        @if($item && $item->image)
            <div style="margin-top:12px">
                <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/'.$item->image) }}" style="width:180px;height:110px;object-fit:cover;border-radius:16px;border:1px solid rgba(255,255,255,.12)">
            </div>
        @endif
    </div>

    <div style="margin-top:18px">
        <label>მოკლე ტექსტი (ქართული)</label>
        <textarea name="excerpt" rows="4">{{ old('excerpt', $item->excerpt ?? '') }}</textarea>
    </div>

    <div class="grid" style="margin-top:12px">
        <div>
            <label>Short text (English)</label>
            <textarea name="excerpt_en" rows="4">{{ old('excerpt_en', $item->excerpt_en ?? '') }}</textarea>
        </div>
        <div>
            <label>Краткий текст (Русский)</label>
            <textarea name="excerpt_ru" rows="4">{{ old('excerpt_ru', $item->excerpt_ru ?? '') }}</textarea>
        </div>
    </div>

    <div style="margin-top:18px">
        <label>სრული ტექსტი (ქართული)</label>
        <textarea name="content" rows="10">{{ old('content', $item->content ?? '') }}</textarea>
    </div>

    <div class="grid" style="margin-top:12px">
        <div>
            <label>Full text (English)</label>
            <textarea name="content_en" rows="10">{{ old('content_en', $item->content_en ?? '') }}</textarea>
        </div>
        <div>
            <label>Полный текст (Русский)</label>
            <textarea name="content_ru" rows="10">{{ old('content_ru', $item->content_ru ?? '') }}</textarea>
        </div>
    </div>

    <div class="grid" style="margin-top:18px">
        <div>
            <label>გამოქვეყნების თარიღი</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($item->published_at ?? null)->format('Y-m-d\TH:i')) }}">
        </div>
        <div style="display:flex;align-items:end;gap:18px;padding-bottom:12px">
            <label style="display:flex;gap:8px;align-items:center;">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured ?? false) ? 'checked' : '' }}>
                Featured
            </label>

            <label style="display:flex;gap:8px;align-items:center;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                Active
            </label>
        </div>
    </div>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
