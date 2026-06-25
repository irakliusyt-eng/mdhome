@extends('mdadmin.layout')

@section('content')
<div class="top">
    <div>
        <h1>Edit Featured Product</h1>
        <p style="margin:8px 0 0;color:#94a3b8;">{{ $featuredProduct->slot_key }}</p>
    </div>
    <a class="btn" href="{{ route('mdadmin.featured-products.index') }}">← Back</a>
</div>

<form method="POST" action="{{ route('mdadmin.featured-products.update', $featuredProduct) }}">
    @csrf
    @method('PUT')

    <div class="form-grid">
        <div class="form-card">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $featuredProduct->title) }}">

            <label>Select Product</label>
            <select name="product_id">
                <option value="">— Select Product —</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ (string) old('product_id', $featuredProduct->product_id) === (string) $product->id ? 'selected' : '' }}>
                        {{ $product->name }} — {{ $product->monthly_price ?: $product->price }}
                    </option>
                @endforeach
            </select>

            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $featuredProduct->sort_order) }}">

            <label class="check-row">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $featuredProduct->is_active) ? 'checked' : '' }}>
                <span>Active</span>
            </label>

            <button class="save-btn" type="submit">Save Product</button>
        </div>

        <div class="preview-card">
            <div class="preview-title">Current Product</div>
            @if($featuredProduct->product && $featuredProduct->product->image)
                <img src="{{ str_starts_with($featuredProduct->product->image, 'http') ? $featuredProduct->product->image : asset('storage/' . $featuredProduct->product->image) }}" alt="{{ $featuredProduct->product->name }}">
                <h2>{{ $featuredProduct->product->name }}</h2>
            @else
                <div class="empty-preview">No product selected</div>
            @endif
        </div>
    </div>
</form>

<style>
.form-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:20px}
.form-card,.preview-card{border-radius:24px;border:1px solid rgba(148,163,184,.14);background:linear-gradient(180deg,rgba(15,23,42,.98),rgba(2,6,23,.96));box-shadow:0 22px 55px rgba(0,0,0,.20);padding:22px}
.form-card label{display:block;margin:16px 0 8px;color:#cbd5e1;font-weight:900;font-size:13px}
.form-card input[type="text"],.form-card input[type="number"],.form-card select{width:100%;border:1px solid rgba(148,163,184,.18);background:rgba(2,6,23,.75);color:#fff;border-radius:14px;padding:13px 14px;outline:none}
.form-card select option{background:#020617;color:#fff}
.check-row{display:flex!important;align-items:center;gap:10px}
.check-row input{width:18px;height:18px}
.save-btn{margin-top:22px;width:100%;height:48px;border:0;border-radius:16px;background:linear-gradient(135deg,#ef4444,#991b1b);color:#fff;font-weight:900;cursor:pointer}
.preview-title{color:#94a3b8;font-weight:900;margin-bottom:14px}
.preview-card img{width:100%;max-height:420px;object-fit:cover;border-radius:18px;display:block}
.preview-card h2{color:#fff;margin:16px 0 0}
.empty-preview{height:260px;border-radius:18px;background:rgba(148,163,184,.08);display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:900}
@media(max-width:900px){.form-grid{grid-template-columns:1fr}}
</style>
@endsection
