<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product->landing_title ?: $product->name }} | MDHOME</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;background:#030506;color:#fff}
a{text-decoration:none;color:inherit}
.page{
    min-height:100vh;
    background:
        radial-gradient(circle at 76% 8%,rgba(255,23,68,.22),transparent 32%),
        radial-gradient(circle at 12% 20%,rgba(255,23,68,.10),transparent 28%),
        #030506;
}
.wrap{max-width:1220px;margin:auto;padding:0 24px}
.nav{position:sticky;top:0;z-index:99;background:rgba(3,5,6,.74);backdrop-filter:blur(22px);border-bottom:1px solid rgba(255,255,255,.08)}
.navin{max-width:1220px;margin:auto;padding:18px 24px;display:flex;justify-content:space-between;align-items:center}
.logo{font-size:25px;font-weight:1000;letter-spacing:-1px}
.nav a.btn-top{padding:12px 18px;border-radius:999px;background:linear-gradient(135deg,#ff1744,#ff4d4d);font-weight:1000}
.hero{min-height:calc(100vh - 76px);display:grid;grid-template-columns:1.05fr .95fr;gap:42px;align-items:center;padding:52px 0}
.kicker{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(255,23,68,.12);border:1px solid rgba(255,23,68,.28);color:#ff6b83;font-size:12px;font-weight:1000;letter-spacing:.08em}
h1{font-size:clamp(42px,5vw,78px);line-height:.9;letter-spacing:-4px;margin:18px 0}
.lead{max-width:620px;color:rgba(255,255,255,.68);font-size:18px;line-height:1.7}
.actions{display:flex;gap:12px;margin-top:28px}
.btn{height:56px;padding:0 24px;border-radius:18px;display:inline-flex;align-items:center;justify-content:center;font-weight:1000}
.buy{background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff;box-shadow:0 16px 44px rgba(255,23,68,.25)}
.dark{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.11)}
.visual{min-height:590px;border-radius:38px;overflow:hidden;position:relative;border:1px solid rgba(255,255,255,.1);box-shadow:0 45px 130px rgba(0,0,0,.56)}
.visual img{width:100%;height:100%;min-height:590px;object-fit:cover;display:block}
.visual:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.72),transparent 58%)}
.badges{position:absolute;left:22px;right:22px;bottom:22px;z-index:2;display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.badges span{padding:13px;border-radius:16px;background:rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(12px);text-align:center;font-weight:900;color:#fff}
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:22px 0}
.metric{padding:16px;border-radius:20px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.09);text-align:center}
.metric b{display:block;color:#fff}.metric span{display:block;color:rgba(255,255,255,.52);font-size:12px;margin-top:5px}
.offer{padding:22px;border-radius:28px;background:linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.12)}
.price-row{display:flex;justify-content:space-between;gap:18px;align-items:end}
.small{color:rgba(255,255,255,.52);font-size:13px;font-weight:900}
.price{font-size:35px;color:#ff1744;font-weight:1000}
.month{font-size:34px;color:#fff;font-weight:1000}
.banks{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:16px}
.bank{padding:14px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)}
.bank b{display:block}.bank span{font-weight:1000;color:#ff6b83}
.section{padding:60px 0}
.title{display:flex;justify-content:space-between;align-items:end;margin-bottom:22px;gap:20px}
.title h2{font-size:40px;letter-spacing:-1.6px}
.title p{color:rgba(255,255,255,.58);line-height:1.5;max-width:470px}
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.feature{padding:24px;border-radius:28px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.08)}
.feature i{font-style:normal;font-size:28px;color:#ff6b83}
.feature h3{font-size:22px;margin:16px 0 8px}
.feature p{color:rgba(255,255,255,.58);line-height:1.55}
.cta{margin:35px 0 80px;padding:42px;border-radius:38px;text-align:center;background:linear-gradient(135deg,#ff1744,#4b0715);box-shadow:0 35px 110px rgba(255,23,68,.2)}
.cta h2{font-size:42px;letter-spacing:-1.8px}.cta p{color:#ffd9df;line-height:1.6;margin:12px auto 24px;max-width:680px}
.cta .btn{background:#fff;color:#111}
@media(max-width:900px){
    .wrap{padding:0 14px}.hero{grid-template-columns:1fr;padding:30px 0}.visual{min-height:420px}.visual img{min-height:420px}
    h1{letter-spacing:-2px}.actions{flex-direction:column}.btn{width:100%}
    .badges,.metrics,.banks,.features{grid-template-columns:1fr}
    .price-row{display:block}.title{display:block}.title h2{font-size:32px}.title p{margin-top:10px}
}
</style>
</head>
<body>
@php
    $hero = $product->landing_hero_image ?: $product->image;
    if ($hero && !str_starts_with($hero, 'http')) $hero = asset('storage/'.$hero);
    if (!$hero) $hero = 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1400&q=90';

    $title = $product->landing_title ?: $product->name;
    $subtitle = $product->landing_subtitle ?: ($product->short_description ?: $product->description);
    $cta = $product->landing_cta_text ?: 'შეუკვეთე ახლა';

    $badges = array_filter([
        $product->landing_badge_1 ?: 'Premium Quality',
        $product->landing_badge_2 ?: 'Installment',
        $product->landing_badge_3 ?: 'Fast Delivery',
    ]);
@endphp

<div class="page">
    <nav class="nav">
        <div class="navin">
            <a class="logo" href="/">MDHOME</a>
            <a class="btn-top" href="#order">შეკვეთა</a>
        </div>
    </nav>

    <main class="wrap">
        <section class="hero">
            <div>
                <span class="kicker">{{ strtoupper($product->landing_template ?: 'PREMIUM LANDING') }}</span>
                <h1>{{ $title }}</h1>
                <p class="lead">{{ $subtitle }}</p>

                <div class="metrics">
                    <div class="metric"><b>Premium</b><span>ხარისხი</span></div>
                    <div class="metric"><b>24 თვე</b><span>განვადება</span></div>
                    <div class="metric"><b>Fast</b><span>მიწოდება</span></div>
                    <div class="metric"><b>MDHOME</b><span>გარანტია</span></div>
                </div>

                <div class="offer">
                    <div class="price-row">
                        <div>
                            <div class="small">სრული ფასი</div>
                            <div class="price">{{ $product->price ?: 'ფასი შეთანხმებით' }}</div>
                        </div>
                        <div>
                            <div class="small">თვეში</div>
                            <div class="month">{{ $product->monthly_price ?: '—' }}</div>
                        </div>
                    </div>

                    <div class="banks">
                        <div class="bank"><b>TBC</b><span>{{ $product->tbc_monthly ?: $product->monthly_price ?: '—' }}</span></div>
                        <div class="bank"><b>BOG</b><span>{{ $product->bog_monthly ?: $product->monthly_price ?: '—' }}</span></div>
                        <div class="bank"><b>Credo</b><span>{{ $product->credo_monthly ?: $product->monthly_price ?: '—' }}</span></div>
                    </div>

                    <div class="actions">
                        <a class="btn buy" href="tel:+995551399978">{{ $cta }}</a>
                        <a class="btn dark" href="/products">ყველა პროდუქტი</a>
                    </div>
                </div>
            </div>

            <div class="visual">
                <img src="{{ $hero }}" alt="{{ $title }}">
                <div class="badges">
                    @foreach($badges as $badge)
                        <span>{{ $badge }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section">
            <div class="title">
                <div>
                    <h2>რატომ ეს პროდუქტი?</h2>
                </div>
                <p>ეს სექცია ავტომატურად იქმნება Landing Builder-იდან შევსებული ინფორმაციით.</p>
            </div>

            <div class="features">
                <div class="feature"><i>◆</i><h3>{{ $product->landing_badge_1 ?: 'Premium Design' }}</h3><p>გამორჩეული ვიზუალი და კომფორტული გამოყენება.</p></div>
                <div class="feature"><i>●</i><h3>{{ $product->landing_badge_2 ?: 'Easy Payment' }}</h3><p>შესაძლებელია განვადებით შეძენა რამდენიმე ბანკით.</p></div>
                <div class="feature"><i>▣</i><h3>{{ $product->landing_badge_3 ?: 'MDHOME Support' }}</h3><p>კონსულტაცია, შეკვეთა და მიწოდების ორგანიზება.</p></div>
            </div>
        </section>

        <section class="cta" id="order">
            <h2>{{ $title }}</h2>
            <p>{{ $subtitle }}</p>
            <a class="btn" href="tel:+995551399978">📞 დარეკვა +995 551 39 99 78</a>
        </section>
    </main>
</div>
@include('partials.auto-translate')
</body>
</html>
