@extends('mdadmin.layout')

@section('content')
<div class="top">
    <div>
        <h1>Homepage Slides</h1>
        <p style="margin:8px 0 0;color:#94a3b8;">Desktop homepage slider photos management</p>
    </div>
</div>

@if(session('success'))
    <div style="margin-bottom:18px;padding:14px 16px;border-radius:16px;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.22);color:#bbf7d0;font-weight:800;">
        {{ session('success') }}
    </div>
@endif

<div class="slide-grid">
    @forelse($slides as $slide)
        <div class="slide-card">
            <div class="slide-img">
                @if($slide->image)
                    <img src="{{ asset('storage/' . $slide->image) }}" alt="{{ $slide->title }}">
                @else
                    <div class="empty-img">No Image</div>
                @endif
            </div>

            <div class="slide-body">
                <div class="slide-key">{{ $slide->key }}</div>
                <h2>{{ $slide->title ?: 'Untitled slide' }}</h2>

                <div class="slide-meta">
                    <span>Order: {{ $slide->sort_order }}</span>
                    <span class="{{ $slide->is_active ? 'active' : 'inactive' }}">
                        {{ $slide->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <a class="edit-btn" href="{{ route('mdadmin.homepage-slides.edit', $slide) }}">Edit Photo</a>
            </div>
        </div>
    @empty
        <div class="card">
            ჯერ სლაიდები არ არის.
        </div>
    @endforelse
</div>

<style>
.slide-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}
.slide-card{
    overflow:hidden;
    border-radius:24px;
    border:1px solid rgba(148,163,184,.14);
    background:linear-gradient(180deg,rgba(15,23,42,.98),rgba(2,6,23,.96));
    box-shadow:0 22px 55px rgba(0,0,0,.22);
}
.slide-img{
    height:220px;
    background:#020617;
    overflow:hidden;
}
.slide-img img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.empty-img{
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#64748b;
    font-weight:900;
}
.slide-body{
    padding:18px;
}
.slide-key{
    display:inline-flex;
    padding:6px 10px;
    border-radius:999px;
    background:rgba(239,68,68,.12);
    color:#fecaca;
    font-size:11px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
}
.slide-body h2{
    margin:12px 0 12px;
    color:#fff;
    font-size:20px;
}
.slide-meta{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
    color:#94a3b8;
    font-size:13px;
    margin-bottom:16px;
}
.slide-meta span{
    padding:6px 9px;
    border-radius:999px;
    background:rgba(148,163,184,.10);
}
.slide-meta .active{
    color:#bbf7d0;
    background:rgba(34,197,94,.14);
}
.slide-meta .inactive{
    color:#fecaca;
    background:rgba(239,68,68,.14);
}
.edit-btn{
    display:flex;
    height:44px;
    align-items:center;
    justify-content:center;
    border-radius:14px;
    background:linear-gradient(135deg,#ef4444,#991b1b);
    color:#fff;
    text-decoration:none;
    font-weight:900;
}
@media(max-width:1100px){
    .slide-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:700px){
    .slide-grid{grid-template-columns:1fr}
}
</style>
@endsection
