@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $mode === 'create' ? 'ახალი პროდუქტი' : 'პროდუქტის რედაქტირება' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.products.index') }}">← უკან</a>
</div>

@if($errors->any())
    <div class="alert">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ $mode === 'create' ? route('mdadmin.products.store') : route('mdadmin.products.update', $product) }}">
    @csrf
    @if($mode === 'edit')
        @method('PUT')
    @endif

    <div class="form">
        <div class="field">
            <label>პროდუქტის სახელი</label>
            <input name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="field">
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $product->slug) }}" placeholder="x6-pro">
        </div>

        <div class="field">
            <label>სრული ფასი</label>
            <input name="price" value="{{ old('price', $product->price) }}" placeholder="2,999₾">
        </div>

        <div class="field">
            <label>თვეში</label>
            <input name="monthly_price" value="{{ old('monthly_price', $product->monthly_price) }}" placeholder="79₾">
        </div>

        <div class="field">
            <label>TBC თვეში</label>
            <input name="tbc_monthly" value="{{ old('tbc_monthly', $product->tbc_monthly) }}" placeholder="82₾">
        </div>

        <div class="field">
            <label>BOG თვეში</label>
            <input name="bog_monthly" value="{{ old('bog_monthly', $product->bog_monthly) }}" placeholder="82₾">
        </div>

        <div class="field">
            <label>Credo თვეში</label>
            <input name="credo_monthly" value="{{ old('credo_monthly', $product->credo_monthly) }}" placeholder="76₾">
        </div>

        <div class="field">
            <label>Sort Order</label>
            <input name="sort_order" type="number" value="{{ old('sort_order', $product->sort_order ?? 0) }}">
        </div>

        <div class="field full">
            <label>მთავარი ფოტო URL</label>
            <input name="image" value="{{ old('image', $product->image) }}">
        </div>

        <div class="field full">
            <label>მოკლე აღწერა</label>
            <textarea name="short_description">{{ old('short_description', $product->short_description) }}</textarea>
        </div>

        <div class="field full">
            <label>სრული აღწერა</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="field check">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
            <label style="margin:0">Featured</label>
        </div>

        <div class="field check">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
            <label style="margin:0">Active</label>
        </div>
    </div>

    <button class="btn" style="margin-top:18px" type="submit">
        {{ $mode === 'create' ? 'დამატება' : 'შენახვა' }}
    </button>
</form>
@endsection
