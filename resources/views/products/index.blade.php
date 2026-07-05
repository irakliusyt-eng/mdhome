<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>პროდუქცია | MDHOME</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;background:#030506;color:#fff}
a{text-decoration:none;color:inherit}
.page{min-height:100vh;background:radial-gradient(circle at 80% 5%,rgba(255,23,68,.2),transparent 32%),#030506}
.wrap{max-width:1240px;margin:auto;padding:26px 20px 80px}
.top{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px}
.logo{font-size:27px;font-weight:1000;letter-spacing:-1px}
.back{padding:12px 17px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);font-weight:900}
.hero{padding:58px 0 38px}
.kicker{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(255,23,68,.12);border:1px solid rgba(255,23,68,.28);color:#ff5f78;font-size:12px;font-weight:1000}
h1{font-size:64px;line-height:.9;letter-spacing:-3px;margin:18px 0}
.lead{max-width:690px;color:rgba(255,255,255,.66);font-size:17px;line-height:1.7}
.filters{display:flex;flex-wrap:wrap;gap:10px;margin:28px 0 34px}
.filter{padding:12px 15px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:#ddd;font-weight:900}
.filter.active{background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.card{border-radius:32px;background:linear-gradient(180deg,rgba(255,255,255,.075),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.09);overflow:hidden;transition:.25s}
.card:hover{transform:translateY(-6px);border-color:rgba(255,23,68,.55);box-shadow:0 28px 90px rgba(255,23,68,.12)}
.img{height:285px;background-size:cover;background-position:center;position:relative}
.img:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.72),transparent 55%)}
.badge{position:absolute;left:16px;bottom:16px;z-index:2;padding:8px 11px;border-radius:999px;background:rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.14);font-size:11px;font-weight:1000;color:#ff7b91}
.body{padding:20px}
.body h3{font-size:25px;line-height:1.12;margin-bottom:9px}
.body p{color:rgba(255,255,255,.58);line-height:1.5;min-height:46px}
.price-row{display:flex;justify-content:space-between;gap:14px;align-items:end;margin:18px 0}
.price{font-size:27px;font-weight:1000;color:#ff1744}.old-price{font-size:14px;color:rgba(255,255,255,.45);text-decoration:line-through;font-weight:900;margin-bottom:4px}
.month{font-size:13px;color:#bbb;font-weight:900}
.actions{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.btn{height:50px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-weight:1000}
.buy{background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff}
.inst{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1)}
.empty{padding:35px;border-radius:28px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:#bbb}
@media(max-width:900px){
    .wrap{padding:18px 14px 90px}
    h1{font-size:42px;letter-spacing:-1.8px}
    .grid{grid-template-columns:1fr}
    .img{height:260px}
}
</style>
</head>
<body>
<div class="page">
    <div class="wrap">
        <div class="top">
            <a class="logo" href="/">MDHOME</a>
            <a class="back" href="/">← მთავარზე</a>
        </div>

        <section class="hero">
            <span class="kicker">MDHOME PRODUCTS</span>
            <h1>პროდუქცია</h1>
            <p class="lead">ყველა პრემიუმ პროდუქტი ერთ სივრცეში — სარბენი ბილიკები, მასაჟორები, ტენისის მაგიდა, ბილიარდი და სხვა სპორტული ინვენტარი.</p>
        </section>

        <div class="filters">
            <a class="filter {{ !$category ? 'active' : '' }}" href="{{ route('products.index') }}">ყველა</a>
            <a class="filter {{ $category === 'treadmills' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'treadmills']) }}">სარბენი ბილიკები</a>
            <a class="filter {{ $category === 'massage' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'massage']) }}">მასაჟორები</a>
            <a class="filter {{ $category === 'tennis' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'tennis']) }}">ტენისი</a>
            <a class="filter {{ $category === 'billiard' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'billiard']) }}">ბილიარდი</a>
            <a class="filter {{ $category === 'metal-detectors' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'metal-detectors']) }}">მეტალოდეტექტორები</a>
        </div>

        @if($products->count())
            <div class="grid">
                @foreach($products as $product)
                    @php
                        $img = $product->image
                            ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image))
                            : 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=900&q=90';

                        $cat = $product->category_key ?: 'premium';
                    @endphp

                    <article class="card">
                        <a href="{{ route('product.show', $product->slug) }}">
                            <div class="img" style="background-image:url('{{ $img }}')">
                                <span class="badge">{{ strtoupper($cat) }}</span>
                            </div>
                        </a>
                        <div class="body">
                            <h3>{{ $product->name }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($product->short_description ?: $product->description, 95) }}</p>

                            <div class="price-row">
                                @if(!empty($product->old_price))<div class="old-price">{{ $product->old_price }}</div>@endif
                                <div class="price">{{ $product->price ?: 'ფასი შეთანხმებით' }}</div>
                                <div class="month">თვეში {{ $product->monthly_price ?: '—' }}</div>
                            </div>

                            <div class="actions">
                                <a class="btn buy" href="{{ route('product.show', $product->slug) }}">ნახვა</a>
                                <a class="btn inst" href="{{ route('product.show', $product->slug) }}">განვადება</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty">პროდუქტები ჯერ არ არის დამატებული.</div>
        @endif
    </div>
</div>
@include('partials.auto-translate')
</body>
</html>
