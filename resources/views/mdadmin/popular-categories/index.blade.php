@extends('mdadmin.layout')

@section('content')
<div class="top">
    <div>
        <h1>Popular Categories</h1>
        <p style="margin:8px 0 0;color:#94a3b8;">Homepage category cards product management</p>
    </div>
</div>

@if(session('success'))
    <div style="margin-bottom:18px;padding:14px 16px;border-radius:16px;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.22);color:#bbf7d0;font-weight:800;">
        {{ session('success') }}
    </div>
@endif

<div class="pc-grid">
    @foreach($categories as $category)
        <div class="pc-card">
            <div class="pc-img">
                @if($category->product && $category->product->image)
                    <img src="{{ str_starts_with($category->product->image, 'http') ? $category->product->image : asset('storage/' . $category->product->image) }}" alt="{{ $category->product->name }}">
                @else
                    <div class="empty-img">No Product</div>
                @endif
            </div>

            <div class="pc-body">
                <div class="pc-key">{{ $category->key }}</div>
                <h2>{{ $category->title }}</h2>
                <p>{{ $category->product?->name ?: 'პროდუქტი არ არის არჩეული' }}</p>

                <div class="pc-meta">
                    <span>Order: {{ $category->sort_order }}</span>
                    <span class="{{ $category->is_active ? 'active' : 'inactive' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <a class="edit-btn" href="{{ route('mdadmin.popular-categories.edit', $category) }}">Edit Category</a>
            </div>
        </div>
    @endforeach
</div>

<style>
.pc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.pc-card{overflow:hidden;border-radius:24px;border:1px solid rgba(148,163,184,.14);background:linear-gradient(180deg,rgba(15,23,42,.98),rgba(2,6,23,.96));box-shadow:0 22px 55px rgba(0,0,0,.22)}
.pc-img{height:210px;background:#020617;overflow:hidden}
.pc-img img{width:100%;height:100%;object-fit:cover;display:block}
.empty-img{height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:900}
.pc-body{padding:18px}
.pc-key{display:inline-flex;padding:6px 10px;border-radius:999px;background:rgba(239,68,68,.12);color:#fecaca;font-size:11px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
.pc-body h2{margin:12px 0 8px;color:#fff;font-size:20px}
.pc-body p{margin:0 0 14px;color:#94a3b8;font-size:13px}
.pc-meta{display:flex;gap:8px;flex-wrap:wrap;color:#94a3b8;font-size:13px;margin-bottom:16px}
.pc-meta span{padding:6px 9px;border-radius:999px;background:rgba(148,163,184,.10)}
.pc-meta .active{color:#bbf7d0;background:rgba(34,197,94,.14)}
.pc-meta .inactive{color:#fecaca;background:rgba(239,68,68,.14)}
.edit-btn{display:flex;height:44px;align-items:center;justify-content:center;border-radius:14px;background:linear-gradient(135deg,#ef4444,#991b1b);color:#fff;text-decoration:none;font-weight:900}
@media(max-width:1200px){.pc-grid{grid-template-columns:1fr 1fr}}
@media(max-width:700px){.pc-grid{grid-template-columns:1fr}}
</style>
@endsection
