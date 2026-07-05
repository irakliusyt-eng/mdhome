<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>პრემიუმ მასაჟორები — MDHOME</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"Inter",Arial,sans-serif;background:#030303;color:#fff;overflow-x:hidden}
        a{text-decoration:none;color:inherit}
        .wrap{max-width:1280px;margin:0 auto;padding:26px 20px 90px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
        .brand{font-size:28px;font-weight:1000;letter-spacing:-1px}
        .back{padding:13px 18px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);font-weight:900}
        .hero{min-height:500px;border-radius:48px;padding:42px;display:grid;grid-template-columns:1fr .9fr;gap:30px;align-items:center;background:radial-gradient(circle at 75% 18%,rgba(255,23,68,.22),transparent 34%),linear-gradient(135deg,#111,#050505);border:1px solid rgba(255,255,255,.12);box-shadow:0 45px 140px rgba(0,0,0,.62);overflow:hidden;position:relative}
        .hero:after{content:"";position:absolute;right:-120px;bottom:-160px;width:520px;height:520px;background:rgba(255,100,20,.12);filter:blur(80px);border-radius:50%}
        .kicker{display:inline-flex;padding:10px 14px;border-radius:999px;background:rgba(255,23,68,.13);border:1px solid rgba(255,23,68,.28);color:#ff4d6d;font-size:12px;font-weight:1000;letter-spacing:.08em}
        h1{font-size:54px;line-height:.9;letter-spacing:-4px;margin:18px 0}
        .lead{max-width:620px;color:#cfcfcf;font-size:18px;line-height:1.7}
        .hero-actions{display:flex;gap:12px;margin-top:28px}
        .btn{height:54px;padding:0 22px;border-radius:18px;display:inline-flex;align-items:center;justify-content:center;font-weight:1000}
        .btn-main{background:linear-gradient(135deg,#ff1744,#ff2f2f);color:#fff;box-shadow:0 18px 45px rgba(255,23,68,.28)}
        .btn-ghost{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.13)}
        .visual{position:relative;min-height:470px;border-radius:40px;background:linear-gradient(180deg,rgba(0,0,0,.04),rgba(0,0,0,.92)),url('https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1300&q=90') center/cover;border:1px solid rgba(255,255,255,.14);box-shadow:inset 0 1px 0 rgba(255,255,255,.08)}
        .float{position:absolute;padding:14px 16px;border-radius:22px;background:rgba(0,0,0,.58);border:1px solid rgba(255,255,255,.13);backdrop-filter:blur(16px);box-shadow:0 18px 50px rgba(0,0,0,.35)}
        .float b{display:block;font-size:20px;color:#ff4d6d}
        .float span{font-size:12px;color:#ddd;font-weight:800}
        .f1{top:24px;right:24px}.f2{bottom:28px;left:24px}.f3{bottom:28px;right:24px}
        .section-head{display:flex;justify-content:space-between;align-items:end;gap:24px;margin:45px 0 20px}
        .section-head h2{font-size:46px;letter-spacing:-2px}
        .section-head p{max-width:430px;color:#999;line-height:1.6}
        .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:22px}
        .product{min-height:450px;border-radius:40px;overflow:hidden;background:#101010;border:1px solid rgba(255,255,255,.1);position:relative;transition:.28s}
        .product:hover{transform:translateY(-7px);border-color:rgba(255,23,68,.55);box-shadow:0 30px 100px rgba(255,23,68,.12)}
        .pimg{height:250px;background-size:cover;background-position:center;position:relative}
        .pimg:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(16,16,16,1),transparent 62%)}
        .pbody{padding:26px;position:relative;margin-top:-45px;z-index:2}
        .tag{display:inline-flex;padding:8px 11px;border-radius:999px;background:rgba(255,23,68,.14);border:1px solid rgba(255,23,68,.25);color:#ff4d6d;font-size:11px;font-weight:1000}
        .product h3{font-size:34px;line-height:1;margin:15px 0 10px;letter-spacing:-1.3px}
        .product p{color:#aaa;line-height:1.55;min-height:50px}
        .meta{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:18px 0}
        .meta div{padding:13px;border-radius:18px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.08)}
        .meta b{display:block;color:#fff;font-size:16px}
        .meta span{font-size:11px;color:#999;font-weight:800}
        .price-row{display:flex;align-items:end;justify-content:space-between;gap:14px;margin-top:18px}
        .price{font-size:28px;font-weight:1000;color:#ff1744}
        .monthly{color:#bbb;font-weight:900}
        .actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}
        .empty{padding:34px;border-radius:30px;background:#101010;border:1px solid rgba(255,255,255,.1);color:#bbb;line-height:1.7}
        .trust{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:30px}
        .trust div{padding:18px;border-radius:24px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.08)}
        .trust b{display:block;font-size:18px}.trust span{color:#999;font-size:13px}
        @media(max-width:900px){
            .wrap{padding:16px 14px 90px}
            .top{margin-bottom:14px}
            .hero{grid-template-columns:1fr;min-height:auto;padding:24px;border-radius:36px}
            h1{font-size:46px;letter-spacing:-2px}
            .lead{font-size:15px}
            .hero-actions{flex-direction:column}
            .btn{width:100%}
            .visual{min-height:360px;border-radius:30px}
            .float{padding:11px 12px}.f2{left:14px}.f3{right:14px}.f1{right:14px}
            .section-head{display:block;margin-top:44px}
            .section-head h2{font-size:34px}
            .section-head p{margin-top:10px}
            .grid{grid-template-columns:1fr}
            .product{min-height:auto;border-radius:32px}
            .pimg{height:280px}
            .product h3{font-size:28px}
            .meta{grid-template-columns:1fr}
            .price-row{display:block}
            .actions{grid-template-columns:1fr}
            .trust{grid-template-columns:1fr 1fr}
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <a class="brand" href="/">MDHOME</a>
        <a class="back" href="/">← მთავარზე</a>
    </div>

    <section class="hero">
        <div>
            <span class="kicker">PREMIUM HOME SPA</span>
            <h1>მასაჟორები<br>სახლისთვის</h1>
            <p class="lead">აირჩიე პრემიუმ მასაჟორი ყოველდღიური განტვირთვისთვის. თანამედროვე დიზაინი, კომფორტული რეჟიმები და განვადება TBC / BOG / Credo-ში.</p>
            <div class="hero-actions">
                <a class="btn btn-main" href="#products">პროდუქტების ნახვა</a>
                <a class="btn btn-ghost" href="/">მთავარ გვერდზე დაბრუნება</a>
            </div>
        </div>
        <div class="visual">
            <div class="float f1"><b>Zero Gravity</b><span>სრული რელაქსის პოზიცია</span></div>
            <div class="float f2"><b>Home Spa</b><span>ყოველდღიური კომფორტი</span></div>
            <div class="float f3"><b>Installment</b><span>TBC • BOG • Credo</span></div>
        </div>
    </section>

    <div class="trust">
        <div><b>სწრაფი მიწოდება</b><span>თბილისსა და რეგიონებში</span></div>
        <div><b>განვადება</b><span>რამდენიმე ბანკით</span></div>
        <div><b>პრემიუმ ხარისხი</b><span>შერჩეული მოდელები</span></div>
        <div><b>კონსულტაცია</b><span>შერჩევაში დაგეხმარებით</span></div>
    </div>

    <div class="section-head" id="products">
        <div>
            <span class="kicker">COLLECTION</span>
            <h2>აირჩიე შენი მასაჟორი</h2>
        </div>
        <p>ამ კატეგორიაში დამატებული ყველა პროდუქტი ავტომატურად გამოჩნდება აქ Admin Panel-იდან.</p>
    </div>

    @if($products->count())
        <div class="grid">
            @foreach($products as $product)
                @php
                    $img = $product->image
                        ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image))
                        : 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=900&q=90';
                @endphp

                <article class="product">
                    <div class="pimg" style="background-image:url('{{ $img }}')"></div>
                    <div class="pbody">
                        <span class="tag">MASSAGE COLLECTION</span>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($product->short_description ?: $product->description, 120) }}</p>

                        <div class="meta">
                            <div><b>3D / Air</b><span>მასაჟის რეჟიმები</span></div>
                            <div><b>Home Spa</b><span>სახლისთვის</span></div>
                            <div><b>24 თვემდე</b><span>განვადება</span></div>
                        </div>

                        <div class="price-row">
                            <div class="price">{{ $product->price ?: 'ფასი შეთანხმებით' }}</div>
                            <div class="monthly">თვეში {{ $product->monthly_price ?: '—' }}</div>
                        </div>

                        <div class="actions">
                            <a class="btn btn-main" href="{{ route('product.show', $product->slug) }}">პროდუქტის ნახვა</a>
                            <a class="btn btn-ghost" href="{{ route('product.show', $product->slug) }}">განვადება</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty">
            მასაჟორების პროდუქტი ჯერ არ არის დამატებული. Admin Panel-ში პროდუქტს მიუთითე category_key: <b>massage</b>
        </div>
    @endif
</div>
</body>
</html>
