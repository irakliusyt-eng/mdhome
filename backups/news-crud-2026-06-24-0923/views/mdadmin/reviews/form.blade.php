@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $item ? 'Review Edit' : 'New Review' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.reviews.index') }}">← უკან</a>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ $item ? route('mdadmin.reviews.update', $item->id) : route('mdadmin.reviews.store') }}">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="grid">
        <div>
            <label>პროდუქტი</label>
            <select name="product_id" required>
                <option value="">აირჩიე პროდუქტი</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $item->product_id ?? '') == $product->id ? 'selected' : '' }}>
                        #{{ $product->id }} — {{ $product->name }} — {{ $product->slug }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>სახელი</label>
            <input name="name" value="{{ old('name', $item->name ?? '') }}" required>
        </div>

        <div>
            <label>ქალაქი</label>
            <input name="city" value="{{ old('city', $item->city ?? '') }}" placeholder="თბილისი">
        </div>

        <div>
            <label>Rating</label>
            <select name="rating" required>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('rating', $item->rating ?? 5) == $i ? 'selected' : '' }}>
                        {{ $i }} ★
                    </option>
                @endfor
            </select>
        </div>

        <div>
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 1) }}">
        </div>

        <div>
            <label>მომხმარებლის ფოტო</label>
            <input type="file" name="avatar_file" accept="image/*">
        </div>
    </div>

    @if($item && !empty($item->avatar))
        <div style="margin-top:18px">
            <label>Current Avatar</label>
            <div style="margin-top:10px">
                <img src="{{ str_starts_with($item->avatar, 'http') ? $item->avatar : asset($item->avatar) }}" style="width:90px;height:90px;border-radius:50%;object-fit:cover;">
            </div>
        </div>
    @endif

    <div style="margin-top:18px">
        <label>კომენტარი</label>
        <textarea name="comment" rows="7" required>{{ old('comment', $item->comment ?? '') }}</textarea>
    </div>

    <label style="display:flex;gap:8px;margin-top:18px;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
        Active
    </label>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
