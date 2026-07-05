<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product['name'] }} | MDHOME</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
    background:#030506;
    color:#fff;
}
a{text-decoration:none;color:inherit}
.page{
    min-height:100vh;
    background:
        radial-gradient(circle at 75% 10%, rgba(0,245,255,.18), transparent 32%),
        radial-gradient(circle at 10% 20%, rgba(40,110,255,.14), transparent 28%),
        #030506;
    overflow:hidden;
}
.wrap{max-width:1220px;margin:auto;padding:0 24px}
.nav{
    position:sticky;
    top:0;
    z-index:100;
    background:rgba(3,5,6,.72);
    backdrop-filter:blur(22px);
    border-bottom:1px solid rgba(255,255,255,.08);
}
.navin{
    max-width:1220px;
    margin:auto;
    padding:18px 24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{font-size:25px;font-weight:950;letter-spacing:-.05em}
.navlinks{display:flex;gap:32px;color:rgba(255,255,255,.72);font-size:14px;font-weight:750}
.navicons{display:flex;gap:12px;align-items:center}
.iconbtn{
    width:38px;height:38px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.12);
    background:rgba(255,255,255,.05);
    display:grid;
    place-items:center;
}
.hero{
    min-height:calc(100vh - 76px);
    display:grid;
    grid-template-columns:1.1fr .9fr;
    gap:42px;
    align-items:center;
    padding:46px 0 40px;
}
.gallery{
    display:grid;
    grid-template-columns:76px 1fr;
    gap:14px;
}
.thumbs{display:flex;flex-direction:column;gap:12px}
.thumb{
    height:76px;
    border-radius:18px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.14);
    background:#111;
}
.thumb:first-child{border-color:#00f0ff;box-shadow:0 0 0 1px rgba(0,240,255,.5)}
.thumb img{width:100%;height:100%;object-fit:cover}
.mainpic{
    position:relative;
    min-height:590px;
    border-radius:34px;
    overflow:hidden;
    background:#0a0d10;
    border:1px solid rgba(255,255,255,.1);
    box-shadow:0 45px 120px rgba(0,0,0,.55);
}
.mainpic img{
    width:100%;
    height:100%;
    min-height:590px;
    object-fit:cover;
    display:block;
    filter:saturate(1.06) contrast(1.04);
}
.mainpic:after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(to top,rgba(0,0,0,.45),transparent 48%);
}
.pic-badges{
    position:absolute;
    left:22px;
    bottom:22px;
    right:22px;
    z-index:2;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}
.pic-badge{
    padding:13px 14px;
    border-radius:16px;
    background:rgba(0,0,0,.42);
    backdrop-filter:blur(14px);
    border:1px solid rgba(255,255,255,.14);
    color:rgba(255,255,255,.82);
    font-size:13px;
    font-weight:800;
    text-align:center;
}
.info{
    padding:18px 0;
}
.back{
    color:rgba(255,255,255,.58);
    font-size:14px;
    margin-bottom:24px;
    display:inline-flex;
}
.tag{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 14px;
    border-radius:999px;
    background:rgba(0,240,255,.09);
    border:1px solid rgba(0,240,255,.26);
    color:#7af7ff;
    font-size:13px;
    font-weight:900;
    margin-bottom:16px;
}
h1{
    margin:0 0 14px;
    font-size:clamp(38px,4.5vw,62px);
    line-height:.98;
    letter-spacing:-.055em;
}
.desc{
    margin:0 0 24px;
    color:rgba(255,255,255,.68);
    font-size:16px;
    line-height:1.65;
    max-width:560px;
}
.metrics{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
    margin:24px 0;
}
.metric{
    padding:14px 10px;
    text-align:center;
    border-radius:18px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.09);
}
.metric strong{display:block;font-size:15px;margin-bottom:5px}
.metric span{display:block;font-size:11px;color:rgba(255,255,255,.54)}
.buybox{
    padding:22px;
    border-radius:28px;
    background:linear-gradient(145deg,rgba(255,255,255,.1),rgba(255,255,255,.035));
    border:1px solid rgba(255,255,255,.12);
    box-shadow:0 25px 70px rgba(0,0,0,.35);
}
.price-row{
    display:flex;
    justify-content:space-between;
    gap:20px;
    align-items:flex-start;
    margin-bottom:18px;
}
.small{font-size:13px;color:rgba(255,255,255,.55);font-weight:800}
.month{font-size:39px;font-weight:950;color:#16f3ff;letter-spacing:-.04em}
.full{font-size:29px;font-weight:900}
.banks{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
    margin:16px 0;
}
.bank{
    min-height:82px;
    padding:13px;
    border-radius:18px;
    background:rgba(255,255,255,.045);
    border:1px solid rgba(255,255,255,.12);
}
.bank strong{display:block;font-size:14px;margin-bottom:8px}
.bank span{font-size:18px;font-weight:950}
.bank small{color:rgba(255,255,255,.55)}
.bank.tbc{border-color:rgba(0,119,255,.55)}
.bank.bog{border-color:rgba(255,110,36,.55)}
.bank.credo{border-color:rgba(50,220,80,.55)}
.actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin-top:12px;
}
.btn{
    height:56px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    font-weight:950;
    border:1px solid rgba(255,255,255,.13);
}
.buy{background:#12e8f2;color:#001013;box-shadow:0 14px 40px rgba(18,232,242,.22)}
.install{background:rgba(255,255,255,.045)}
.benefits{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin:26px 0 70px;
}
.benefit{
    display:flex;
    gap:16px;
    align-items:center;
    min-height:92px;
    padding:20px;
    border-radius:24px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
}
.benefit i{
    width:44px;height:44px;
    border-radius:14px;
    display:grid;
    place-items:center;
    background:rgba(0,240,255,.1);
    color:#1ef6ff;
    font-style:normal;
    font-size:22px;
}
.benefit strong{display:block;font-size:15px}
.benefit span{display:block;color:rgba(255,255,255,.55);font-size:13px;margin-top:4px}
.block{padding:52px 0}
.title{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:20px;
    margin-bottom:22px;
}
.title h2{
    margin:0;
    font-size:30px;
    letter-spacing:-.04em;
}
.title a{color:rgba(255,255,255,.62);font-size:14px}
.reviews{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}
.review{
    min-height:230px;
    padding:26px;
    border-radius:26px;
    background:linear-gradient(145deg,rgba(255,255,255,.08),rgba(255,255,255,.025));
    border:1px solid rgba(255,255,255,.1);
}
.stars{color:#16f3ff;letter-spacing:3px;margin-bottom:18px}
.quote{font-size:15px;line-height:1.65;color:rgba(255,255,255,.72);margin-bottom:24px}
.person{display:flex;align-items:center;gap:12px}
.avatar{
    width:43px;height:43px;border-radius:50%;
    background:linear-gradient(135deg,#eee,#777);
}
.person strong{display:block;font-size:15px}
.person span{color:rgba(255,255,255,.48);font-size:12px}
.products{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:16px;
}
.card{
    border-radius:26px;
    overflow:hidden;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.09);
    transition:.25s;
}
.card:hover{transform:translateY(-4px);border-color:rgba(0,240,255,.35)}
.cardpic{
    height:205px;
    background:#090b0d;
}
.cardpic img{width:100%;height:100%;object-fit:cover}
.cardbody{padding:18px}
.card h3{margin:0 0 8px;font-size:17px}
.cardprice{color:#13eef8;font-size:21px;font-weight:950;margin-bottom:14px}
.cardbtn{
    height:42px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,.16);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 14px;
    font-size:14px;
    font-weight:850;
}
.cta{
    margin:50px 0 90px;
    min-height:130px;
    border-radius:30px;
    background:linear-gradient(100deg,rgba(255,255,255,.07),rgba(0,240,255,.22));
    border:1px solid rgba(255,255,255,.11);
    display:grid;
    grid-template-columns:70px 1fr 260px;
    gap:22px;
    align-items:center;
    padding:26px 34px;
}
.callcircle{
    width:70px;height:70px;border-radius:50%;
    display:grid;place-items:center;
    background:rgba(0,240,255,.12);
    border:1px solid rgba(0,240,255,.3);
    font-size:28px;
}
.cta h2{margin:0 0 7px;font-size:25px}
.cta p{margin:0;color:rgba(255,255,255,.62)}
.phone{
    height:62px;
    border-radius:20px;
    background:#12e8f2;
    color:#001013;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    font-weight:950;
}
.mobilebar{
    display:none;
    position:fixed;
    left:12px;right:12px;bottom:12px;
    z-index:200;
    padding:12px;
    border-radius:22px;
    background:rgba(5,7,8,.88);
    backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,.13);
    grid-template-columns:1fr 1fr;
    gap:10px;
}
.mobilebar a{
    height:48px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:950;
}
.mobilebar .m-buy{background:#12e8f2;color:#001013}
.mobilebar .m-install{background:rgba(255,255,255,.08)}
@media(max-width:980px){
    .navlinks{display:none}
    .hero{grid-template-columns:1fr;padding:28px 0 26px;min-height:auto}
    .gallery{grid-template-columns:1fr}
    .thumbs{display:none}
    .mainpic,.mainpic img{min-height:410px}
    .benefits{grid-template-columns:1fr}
    .reviews{grid-template-columns:1fr}
    .products{grid-template-columns:1fr 1fr}
    .cta{grid-template-columns:1fr;text-align:center}
    .callcircle{margin:auto}
}
@media(max-width:560px){
    .wrap{padding:0 14px}
    .navin{padding:14px}
    .logo{font-size:22px}
    .navicons .iconbtn:nth-child(1),
    .navicons .iconbtn:nth-child(2){display:none}
    .mainpic,.mainpic img{min-height:330px}
    .pic-badges{grid-template-columns:1fr;left:14px;right:14px;bottom:14px}
    h1{font-size:39px}
    .desc{font-size:15px}
    .metrics{grid-template-columns:repeat(2,1fr)}
    .price-row{align-items:flex-start}
    .month{font-size:32px}
    .full{font-size:24px}
    .banks{grid-template-columns:1fr}
    .actions{grid-template-columns:1fr}
    .products{grid-template-columns:1fr}
    .block{padding:38px 0}
    .title h2{font-size:24px}
    .cta{margin-bottom:95px;padding:24px 18px}
    .phone{width:100%}
    .mobilebar{display:grid}
}

.installment-mini{
    margin-top:14px;
    padding:14px;
    border-radius:18px;
    background:rgba(255,255,255,.045);
    border:1px solid rgba(255,255,255,.1);
}
.installment-mini-title{
    font-size:13px;
    color:rgba(255,255,255,.72);
    font-weight:850;
    margin-bottom:10px;
}
.installment-mini-grid{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:10px;
}
.installment-mini-field{
    padding:10px;
    border-radius:14px;
    background:#101010;
    border:1px solid #2a2a2a;
}
.installment-mini-field label{
    display:block;
    font-size:11px;
    color:rgba(255,255,255,.5);
    margin-bottom:5px;
}
.installment-mini-field input,
.installment-mini-field select{
    width:100%;
    background:transparent;
    border:0;
    outline:0;
    color:#fff;
    font-weight:900;
    font-size:14px;
}
.installment-mini-result{
    padding:10px;
    border-radius:14px;
    background:linear-gradient(135deg,var(--red),var(--red2));
    color:#fff;
}
.installment-mini-result small{
    display:block;
    font-size:11px;
    opacity:.82;
    margin-bottom:4px;
}
.installment-mini-result strong{
    font-size:19px;
    font-weight:950;
}
.installment-mini-note{
    margin-top:8px;
    font-size:11px;
    color:rgba(255,255,255,.46);
}
@media(max-width:560px){
    .installment-mini-grid{grid-template-columns:1fr}
}



.order-modal{
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    background:
        radial-gradient(circle at 50% 0%, rgba(18,232,242,.18), transparent 34%),
        rgba(0,0,0,.78);
    backdrop-filter:blur(18px);
    padding:18px;
}
.order-modal.active{display:flex}
.order-box{
    width:min(560px,100%);
    position:relative;
    overflow:hidden;
    background:
        linear-gradient(145deg, rgba(13,20,34,.98), rgba(3,6,12,.98)),
        #070b12;
    border:1px solid rgba(255,255,255,.14);
    border-radius:32px;
    padding:28px;
    color:#fff;
    box-shadow:
        0 35px 100px rgba(0,0,0,.68),
        inset 0 1px 0 rgba(255,255,255,.08);
}
.order-box:before{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    right:-80px;
    top:-90px;
    background:radial-gradient(circle, rgba(18,232,242,.28), transparent 65%);
    pointer-events:none;
}
.order-close{
    position:absolute;
    right:18px;
    top:16px;
    width:42px;
    height:42px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    color:#fff;
    font-size:24px;
    cursor:pointer;
}
.order-box h3{
    margin:0 48px 8px 0;
    font-size:28px;
    letter-spacing:-.04em;
}
.order-box p{
    margin:0 0 22px;
    color:rgba(255,255,255,.64);
    line-height:1.5;
}
.order-form{display:grid;gap:13px}
.order-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.order-form input,
.order-form select,
.order-form textarea{
    width:100%;
    border:1px solid rgba(255,255,255,.13);
    background:rgba(255,255,255,.06);
    color:#fff;
    border-radius:17px;
    padding:15px 16px;
    outline:none;
    font-size:14px;
    transition:.2s ease;
}
.order-form input:focus,
.order-form select:focus,
.order-form textarea:focus{
    border-color:rgba(18,232,242,.65);
    box-shadow:0 0 0 4px rgba(18,232,242,.09);
}
.order-form textarea{min-height:92px;resize:vertical}
.order-form input::placeholder,
.order-form textarea::placeholder{color:rgba(255,255,255,.45)}
.bank-choice-title{
    margin:4px 0 -2px;
    color:rgba(255,255,255,.72);
    font-size:13px;
    font-weight:800;
}
.bank-cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}
.bank-radio input{display:none}
.bank-card{
    display:flex;
    flex-direction:column;
    gap:7px;
    min-height:82px;
    padding:14px;
    border-radius:18px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.12);
    cursor:pointer;
    transition:.2s ease;
}
.bank-card i{
    width:34px;
    height:34px;
    border-radius:12px;
    display:grid;
    place-items:center;
    font-style:normal;
    font-weight:950;
}
.bank-card span{font-size:13px;font-weight:900}
.bank-card small{color:rgba(255,255,255,.48);font-size:11px}
.bank-radio input:checked + .bank-card{
    border-color:#12e8f2;
    background:rgba(18,232,242,.10);
    box-shadow:0 0 0 4px rgba(18,232,242,.08);
}
.bank-tbc i{background:#0077ff}
.bank-bog i{background:#ff6e24}
.bank-credo i{background:#22c55e;color:#03120a}
.order-submit{
    margin-top:4px;
    border:0;
    border-radius:18px;
    background:linear-gradient(135deg,#12e8f2,#72f7ff);
    color:#001013;
    font-weight:950;
    padding:16px;
    cursor:pointer;
    font-size:15px;
    box-shadow:0 18px 44px rgba(18,232,242,.22);
}
.order-secure{
    text-align:center;
    color:rgba(255,255,255,.46);
    font-size:12px;
    margin-top:2px;
}
.order-success{
    margin:18px 0;
    padding:14px 16px;
    border-radius:16px;
    background:rgba(20,184,166,.16);
    border:1px solid rgba(20,184,166,.35);
    color:#b7fff4;
    font-weight:800;
}
@media(max-width:640px){
    .order-box{padding:24px 18px;border-radius:26px}
    .order-box h3{font-size:24px}
    .order-row{grid-template-columns:1fr}
    .bank-cards{grid-template-columns:1fr}
}

</style>
</head>

<body>
<div class="page">

<header class="nav">
    <div class="navin">
        <a href="/" class="logo">MDHOME</a>
        <nav class="navlinks">
            <a href="/">მთავარი</a>
            <a href="#banks">განვადება</a>
            <a href="#reviews">შეფასებები</a>
            <a href="#related">სხვა მოდელები</a>
        </nav>
        <div class="navicons">
            <a class="iconbtn" href="/">⌕</a>
            <a class="iconbtn" href="#related">♡</a>
            <a class="iconbtn" href="tel:500059926">☎</a>
        </div>
    </div>
</header>

<main class="wrap">

<section class="hero">
    <div class="gallery">
        <div class="thumbs">
            <div class="thumb">
                <img loading="lazy" decoding="async" src="{{ $product['image'] }}" alt="" onclick="document.getElementById('mainProductImage').src=this.src">
            </div>

            @foreach(($product['gallery'] ?? []) as $galleryImage)
                <div class="thumb">
                    <img loading="lazy" decoding="async" src="{{ $galleryImage }}" alt="" onclick="document.getElementById('mainProductImage').src=this.src">
                </div>
            @endforeach
        </div>

        <div class="mainpic">
            <img loading="lazy" decoding="async" id="mainProductImage" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
            <div class="pic-badges">
                <div class="pic-badge">უფასო მიტანა</div>
                <div class="pic-badge">2 წელი გარანტია</div>
                <div class="pic-badge">სერვისი ადგილზე</div>
            </div>
        </div>
    </div>

    <div class="info">
        <a href="/" class="back">← ყველა პროდუქტი</a>
        <br>
        <div class="tag">✦ პრემიუმ სერია</div>

        <h1>{{ $product['name'] }}</h1>
        <p class="desc">{{ $product['description'] }}</p>

        <div class="metrics">
            <div class="metric"><strong>0–14 კმ/სთ</strong><span>სიჩქარე</span></div>
            <div class="metric"><strong>3.0 HP</strong><span>ძრავი</span></div>
            <div class="metric"><strong>15°</strong><span>დახრა</span></div>
            <div class="metric"><strong>120 KG</strong><span>დატვირთვა</span></div>
        </div>

        <div class="buybox" id="banks">
            <div class="price-row">
                <div>
                    <div class="small">განვადებით თვეში</div>
                    <div class="month">{{ $product['month'] }}-დან</div>
                </div>
                <div style="text-align:right">
                    <div class="small">სრული ფასი</div>
                    <div class="full">{{ $product['price'] }}</div>
                </div>
            </div>

            <div class="banks">
                <a class="bank tbc" href="tel:500059926">
                    <strong>თიბისი</strong>
                    <span>{{ $product['month_bog'] ?? $product['month'] }}</span> <small>/ თვეში</small>
                </a>
                <a class="bank bog" href="tel:500059926">
                    <strong>საქართველოს ბანკი</strong>
                    <span>{{ $product['month_bog'] ?? $product['month'] }}</span> <small>/ თვეში</small>
                </a>
                <a class="bank credo" href="tel:500059926">
                    <strong>კრედო ბანკი</strong>
                    <span>{{ $product['month_credo'] ?? $product['month'] }}</span> <small>/ თვეში</small>
                </a>
            </div>


            <div class="installment-mini">
                <div class="installment-mini-title">განვადების პატარა კალკულატორი</div>

                <div class="installment-mini-grid">
                    <div class="installment-mini-field">
                        <label>თანხა</label>
                        <input id="installmentAmount" type="number" value="{{ preg_replace('/[^0-9]/', '', $product['price']) ?: 2999 }}">
                    </div>

                    <div class="installment-mini-field">
                        <label>თვე</label>
                        <select id="installmentMonths">
                            <option value="12">12 თვე</option>
                            <option value="18">18 თვე</option>
                            <option value="24" selected>24 თვე</option>
                            <option value="36">36 თვე</option>
                        </select>
                    </div>

                    <div class="installment-mini-result">
                        <small>დაახლოებით</small>
                        <strong><span id="installmentResult">0₾</span> / თვეში</strong>
                    </div>
                </div>

                <div class="installment-mini-note">
                    * ზუსტი პირობები დამოკიდებულია არჩეულ ბანკზე და დამტკიცებაზე.
                </div>
            </div>

            <div class="actions">
                <button class="btn buy js-order-open" type="button" data-type="order">🛒 ყიდვა</button>
                <button class="btn install js-order-open" type="button" data-type="installment">💳 განვადებით ყიდვა</button>
            </div>
        </div>
    </div>
</section>

<section class="benefits">
    <div class="benefit"><i>▰</i><div><strong>5 ფენიანი ზედაპირი</strong><span>რბილი და უსაფრთხო სირბილი</span></div></div>
    <div class="benefit"><i>◈</i><div><strong>Shock Absorption</strong><span>მუხლების დაცვა ვარჯიშისას</span></div></div>
    <div class="benefit"><i>⌁</i><div><strong>Bluetooth + APP</strong><span>Kinomap / Zwift მხარდაჭერა</span></div></div>
</section>

@php
    $productReviews = collect();

    if (!empty($product['db_id'])) {
        $productReviews = \Illuminate\Support\Facades\DB::table('reviews')
            ->where('product_id', $product['db_id'])
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }
@endphp

<section class="block" id="reviews">
    <div class="title">
        <h2>რას ამბობენ მომხმარებლები ✦</h2>
        <a href="#related">სხვა მოდელები →</a>
    </div>

    <div class="reviews">
        @forelse($productReviews as $review)
            <div class="review">
                <div class="stars">{{ str_repeat('★', max(1, min(5, (int)($review->rating ?? 5)))) }}</div>
                <div class="quote">“{{ $review->comment }}”</div>
                <div class="person">
                    @if(!empty($review->avatar))
                        <div class="avatar" style="background-image:url('{{ str_starts_with($review->avatar, 'http') ? $review->avatar : asset($review->avatar) }}');background-size:cover;background-position:center;"></div>
                    @else
                        <div class="avatar"></div>
                    @endif
                    <div>
                        <strong>{{ $review->name }}</strong>
                        <span>{{ $review->city ?: 'საქართველო' }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="review">
                <div class="stars">★★★★★</div>
                <div class="quote">“ძალიან ჩუმად მუშაობს. საღამოსაც ვიყენებ და სახლში ხმაური საერთოდ არ მაწუხებს.”</div>
                <div class="person"><div class="avatar"></div><div><strong>ნიკა აბაშიძე</strong><span>თბილისი</span></div></div>
            </div>

            <div class="review">
                <div class="stars">★★★★★</div>
                <div class="quote">“განვადებით ავიღე და ყოველდღე ვიყენებ. დიზაინითაც ძალიან პრემიუმ ჩანს.”</div>
                <div class="person"><div class="avatar"></div><div><strong>მარიამ კიკნაძე</strong><span>ბათუმი</span></div></div>
            </div>

            <div class="review">
                <div class="stars">★★★★★</div>
                <div class="quote">“დახრა და სიჩქარე საკმარისზე მეტია. სახლში ვარჯიშისთვის იდეალური ვარიანტია.”</div>
                <div class="person"><div class="avatar"></div><div><strong>გიორგი ლომიძე</strong><span>ქუთაისი</span></div></div>
            </div>
        @endforelse
    </div>
</section>

<section class="block" id="related">
    <div class="title">
        <h2>შეიძლება მოგეწონოს ✦</h2>
        <a href="/">ყველას ნახვა →</a>
    </div>

    <div class="products">
        <div class="card">
            <div class="cardpic"><img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80" alt=""></div>
            <div class="cardbody">
                <h3>MDHOME X3 Home</h3>
                <div class="cardprice">69₾ <small>/ თვეში</small></div>
                <a class="cardbtn" href="/product/x3-home">ნახვა <span>→</span></a>
            </div>
        </div>

        <div class="card">
            <div class="cardpic"><img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80" alt=""></div>
            <div class="cardbody">
                <h3>MDHOME M1</h3>
                <div class="cardprice">59₾ <small>/ თვეში</small></div>
                <a class="cardbtn" href="/product/m1">ნახვა <span>→</span></a>
            </div>
        </div>

        <div class="card">
            <div class="cardpic"><img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=800&q=80" alt=""></div>
            <div class="cardbody">
                <h3>MDHOME X8 Elite</h3>
                <div class="cardprice">89₾ <small>/ თვეში</small></div>
                <a class="cardbtn" href="/product/x8-elite">ნახვა <span>→</span></a>
            </div>
        </div>

        <div class="card">
            <div class="cardpic"><img loading="lazy" decoding="async" src="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=800&q=80" alt=""></div>
            <div class="cardbody">
                <h3>MDHOME X5</h3>
                <div class="cardprice">72₾ <small>/ თვეში</small></div>
                <a class="cardbtn" href="tel:500059926">შეკვეთა <span>→</span></a>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="callcircle">☎</div>
    <div>
        <h2>გჭირდებათ დახმარება?</h2>
        <p>დაგვიკავშირდით და შეგირჩევთ საუკეთესო მოდელს თქვენი მიზნისთვის.</p>
    </div>
    <a class="phone" href="tel:500059926">500 05 99 26</a>
</section>

</main>


@if(session('success'))
    <div class="wrap">
        <div class="order-success">{{ session('success') }}</div>
    </div>
@endif

<div class="order-modal" id="orderModal">
    <div class="order-box">
        <button class="order-close" type="button" id="orderClose">×</button>
        <h3 id="orderTitle">შეკვეთის მოთხოვნა</h3>
        <p id="orderSubtitle">შეავსეთ ინფორმაცია და გააგრძელეთ შეკვეთის გაფორმება.</p>

        <form class="order-form" method="POST" action="{{ route('orders.store') }}">
            @csrf

            <input type="hidden" name="type" id="orderType" value="order">
            <input type="hidden" name="product_id" value="{{ $product['db_id'] ?? '' }}">
            <input type="hidden" name="product_title" value="{{ $product['name'] }}">

            <div class="order-row">
                <input type="text" name="customer_name" placeholder="სახელი და გვარი" required>
                <input type="tel" name="customer_phone" placeholder="ტელეფონის ნომერი" required>
            </div>

            <input type="text" name="delivery_address" placeholder="მიწოდების მისამართი">

            <div class="bank-choice-title">აირჩიეთ ბანკი / გადახდის მეთოდი</div>

            <div class="bank-cards">
                <label class="bank-radio">
                    <input type="radio" name="bank" value="TBC">
                    <span class="bank-card bank-tbc">
                        <i>T</i>
                        <span>TBC</span>
                        <small>გადახდა / განვადება</small>
                    </span>
                </label>

                <label class="bank-radio">
                    <input type="radio" name="bank" value="BOG">
                    <span class="bank-card bank-bog">
                        <i>B</i>
                        <span>BOG</span>
                        <small>საქართველოს ბანკი</small>
                    </span>
                </label>

                <label class="bank-radio">
                    <input type="radio" name="bank" value="Credo">
                    <span class="bank-card bank-credo">
                        <i>C</i>
                        <span>Credo</span>
                        <small>განვადება</small>
                    </span>
                </label>
            </div>

            <select name="months" id="monthsField" class="installment-only">
                <option value="">აირჩიეთ თვეები</option>
                <option value="12">12 თვე</option>
                <option value="18">18 თვე</option>
                <option value="24">24 თვე</option>
                <option value="36">36 თვე</option>
            </select>

            <textarea name="comment" placeholder="კომენტარი სურვილისამებრ"></textarea>

            <button class="order-submit" type="submit">გაგრძელება</button>
            <div class="order-secure">თქვენი მონაცემები ინახება მხოლოდ შეკვეთის დასამუშავებლად</div>
        </form>
    </div>
</div>

<div class="mobilebar">
    <button class="m-buy js-order-open" type="button" data-type="order">ყიდვა</button>
    <button class="m-install js-order-open" type="button" data-type="installment">განვადება</button>
</div>

</div>

<script>
(function(){
    const amount = document.getElementById('installmentAmount');
    const months = document.getElementById('installmentMonths');
    const result = document.getElementById('installmentResult');

    if(!amount || !months || !result) return;

    function calc(){
        const a = Number(amount.value || 0);
        const m = Number(months.value || 24);
        result.textContent = Math.ceil(a / m) + '₾';
    }

    amount.addEventListener('input', calc);
    months.addEventListener('change', calc);
    calc();
})();
</script>


<script>
(function(){
    const modal = document.getElementById('orderModal');
    const close = document.getElementById('orderClose');
    const typeInput = document.getElementById('orderType');
    const title = document.getElementById('orderTitle');
    const monthsField = document.getElementById('monthsField');
    const subtitle = document.getElementById('orderSubtitle');

    document.querySelectorAll('.js-order-open').forEach(btn => {
        btn.addEventListener('click', function(){
            const type = this.dataset.type || 'order';
            typeInput.value = type;

            if (type === 'installment') {
                title.textContent = 'განვადების მოთხოვნა';
                if (subtitle) subtitle.textContent = 'აირჩიეთ ბანკი და თვეები — განაცხადი შეინახება MDADMIN-ში.';
                if (monthsField) monthsField.style.display = 'block';
            } else {
                title.textContent = 'შეკვეთის გაფორმება';
                if (subtitle) subtitle.textContent = 'შეავსეთ მონაცემები და გააგრძელეთ გადახდაზე.';
                if (monthsField) {
                    monthsField.style.display = 'none';
                    monthsField.value = '';
                }
            }

            modal.classList.add('active');
        });
    });

    if(close){
        close.addEventListener('click', () => modal.classList.remove('active'));
    }

    if(modal){
        modal.addEventListener('click', function(e){
            if(e.target === modal) modal.classList.remove('active');
        });
    }
})();
</script>

@include('partials.auto-translate')
</body>
</html>
