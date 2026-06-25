@extends('mdadmin.layout')

@section('content')
<div class="top">
    <div>
        <h1>Featured Products</h1>
        <p style="margin:8px 0 0;color:#94a3b8;">Homepage treadmill/products section management</p>
    </div>
</div>

@if(session('success'))
    <div style="margin-bottom:18px;padding:14px 16px;border-radius:16px;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.22);color:#bbf7d0;font-weight:800;">
        {{ session('success') }}
    </div>
@endif

<div class="fp-grid">
    @foreach($items as $item)
        <div class="fp-card">
            <div class="fp-img">
                @if($item->product && $item->product->image)
                    <img src="{{ str_starts_with($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                @else
                    <div class="empty-img">No Product</div>
                @endif
            </div>

            <div class="fp-body">
                <div class="fp-key">{{ $item->slot_key }}</div>
                <h2>{{ $item->title }}</h2>
                <p>{{ $item->product?->name ?: 'პროდუქტი არ არის არჩეული' }}</p>

                <div class="fp-meta">
                    <span>Order: {{ $item->sort_order }}</span>
                    <span class="{{ $item->is_active ? 'active' : 'inactive' }}">
                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <a class="edit-btn" href="{{ route('mdadmin.featured-products.edit', $item) }}">Edit Product</a>
            </div>
        </div>
    @endforeach
</div>

<style>
.fp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.fp-card{overflow:hidden;border-radius:24px;border:1px solid rgba(148,163,184,.14);background:linear-gradient(180deg,rgba(15,23,42,.98),rgba(2,6,23,.96));box-shadow:0 22px 55px rgba(0,0,0,.22)}
.fp-img{height:240px;background:#020617;overflow:hidden}
.fp-img img{width:100%;height:100%;object-fit:cover;display:block}
.empty-img{height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:900}
.fp-body{padding:18px}
.fp-key{display:inline-flex;padding:6px 10px;border-radius:999px;background:rgba(239,68,68,.12);color:#fecaca;font-size:11px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
.fp-body h2{margin:12px 0 8px;color:#fff;font-size:20px}
.fp-body p{margin:0 0 14px;color:#94a3b8;font-size:13px}
.fp-meta{display:flex;gap:8px;flex-wrap:wrap;color:#94a3b8;font-size:13px;margin-bottom:16px}
.fp-meta span{padding:6px 9px;border-radius:999px;background:rgba(148,163,184,.10)}
.fp-meta .active{color:#bbf7d0;background:rgba(34,197,94,.14)}
.fp-meta .inactive{color:#fecaca;background:rgba(239,68,68,.14)}
.edit-btn{display:flex;height:44px;align-items:center;justify-content:center;border-radius:14px;background:linear-gradient(135deg,#ef4444,#991b1b);color:#fff;text-decoration:none;font-weight:900}
@media(max-width:1000px){.fp-grid{grid-template-columns:1fr}}
</style>
@endsection
