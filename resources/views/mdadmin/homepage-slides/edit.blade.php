@extends('mdadmin.layout')

@section('content')
<div class="top">
    <div>
        <h1>Edit Homepage Slide</h1>
        <p style="margin:8px 0 0;color:#94a3b8;">{{ $slide->key }} / {{ $slide->title }}</p>
    </div>
    <a class="btn" href="{{ route('mdadmin.homepage-slides.index') }}">← Back</a>
</div>

<form class="premium-form" method="POST" action="{{ route('mdadmin.homepage-slides.update', $slide) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-grid">
        <div class="form-card">
            <label>Slide Title</label>
            <input type="text" name="title" value="{{ old('title', $slide->title) }}">

            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}">

            <label class="check-row">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                <span>Active</span>
            </label>

            <div class="section-title">Slide Products</div>

            @for($i = 1; $i <= 4; $i++)
                @php $field = 'product_' . $i . '_id'; @endphp
                <label>Circle Product {{ $i }}</label>
                <select name="{{ $field }}">
                    <option value="">— Select Product —</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ (string) old($field, $slide->{$field}) === (string) $product->id ? 'selected' : '' }}>
                            {{ $product->name }} — {{ $product->monthly_price ?: $product->price }}
                        </option>
                    @endforeach
                </select>
            @endfor

            <div class="section-title">Optional Slide Background</div>

            <label>Upload New Photo</label>
            <input type="file" name="image" accept="image/*">

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Mobile Hero Photo</label>
            <input type="file" name="mobile_image" accept="image/*">

            @error('mobile_image')
                <div class="error">{{ $message }}</div>
            @enderror

            @if($slide->mobile_image)
                <div style="margin-top:12px;">
                    <img src="{{ asset('storage/' . $slide->mobile_image) }}" alt="{{ $slide->title }}" style="max-width:220px;border-radius:14px;border:1px solid rgba(255,255,255,.12);">
                </div>
            @endif

            <button class="save-btn" type="submit">Save Slide</button>
        </div>

        <div class="preview-card">
            <div class="preview-title">Current Background Photo</div>
            @if($slide->image)
                <img src="{{ asset('storage/' . $slide->image) }}" alt="{{ $slide->title }}">
            @else
                <div class="empty-preview">No background uploaded</div>
            @endif

            <div class="preview-title" style="margin-top:22px;">Selected Products</div>
            <div class="selected-products">
                @foreach([1,2,3,4] as $i)
                    @php
                        $relation = 'product' . $i;
                        $p = $slide->{$relation};
                    @endphp

                    <div class="selected-product">
                        <div class="selected-img">
                            @if($p && $p->image)
                                <img src="{{ str_starts_with($p->image, 'http') ? $p->image : asset('storage/' . $p->image) }}" alt="{{ $p->name }}">
                            @else
                                <span>{{ $i }}</span>
                            @endif
                        </div>
                        <div>
                            <strong>{{ $p?->name ?: 'Not selected' }}</strong>
                            <small>{{ $p?->monthly_price ?: $p?->price ?: '-' }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</form>

<style>
.form-grid{
    display:grid;
    grid-template-columns:.8fr 1.2fr;
    gap:20px;
}
.form-card,.preview-card{
    border-radius:24px;
    border:1px solid rgba(148,163,184,.14);
    background:linear-gradient(180deg,rgba(15,23,42,.98),rgba(2,6,23,.96));
    box-shadow:0 22px 55px rgba(0,0,0,.20);
    padding:22px;
}
.section-title{
    margin:24px 0 8px;
    padding-top:18px;
    border-top:1px solid rgba(148,163,184,.14);
    color:#fecaca;
    font-weight:900;
    font-size:13px;
    letter-spacing:.08em;
    text-transform:uppercase;
}
.form-card label{
    display:block;
    margin:16px 0 8px;
    color:#cbd5e1;
    font-weight:900;
    font-size:13px;
}
.form-card input[type="text"],
.form-card input[type="number"],
.form-card input[type="file"],
.form-card select{
    width:100%;
    border:1px solid rgba(148,163,184,.18);
    background:rgba(2,6,23,.75);
    color:#fff;
    border-radius:14px;
    padding:13px 14px;
    outline:none;
}
.form-card select option{
    background:#020617;
    color:#fff;
}
.check-row{
    display:flex!important;
    align-items:center;
    gap:10px;
}
.check-row input{
    width:18px;
    height:18px;
}
.save-btn{
    margin-top:22px;
    width:100%;
    height:48px;
    border:0;
    border-radius:16px;
    background:linear-gradient(135deg,#ef4444,#991b1b);
    color:#fff;
    font-weight:900;
    cursor:pointer;
}
.preview-title{
    color:#94a3b8;
    font-weight:900;
    margin-bottom:14px;
}
.preview-card > img{
    width:100%;
    max-height:360px;
    object-fit:cover;
    border-radius:18px;
    display:block;
}
.empty-preview{
    height:220px;
    border-radius:18px;
    background:rgba(148,163,184,.08);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#64748b;
    font-weight:900;
}
.selected-products{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}
.selected-product{
    display:flex;
    gap:12px;
    align-items:center;
    padding:12px;
    border-radius:18px;
    background:rgba(148,163,184,.07);
    border:1px solid rgba(148,163,184,.10);
}
.selected-img{
    width:58px;
    height:58px;
    border-radius:999px;
    overflow:hidden;
    flex:0 0 58px;
    background:rgba(239,68,68,.14);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fecaca;
    font-weight:900;
}
.selected-img img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.selected-product strong{
    display:block;
    color:#fff;
    font-size:13px;
}
.selected-product small{
    display:block;
    margin-top:4px;
    color:#94a3b8;
}
.error{
    margin-top:10px;
    color:#fecaca;
    font-weight:800;
}
@media(max-width:900px){
    .form-grid{grid-template-columns:1fr}
}
@media(max-width:600px){
    .selected-products{grid-template-columns:1fr}
}
</style>
@endsection
