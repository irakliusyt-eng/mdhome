<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product->name ?? 'MDHOME Pro Tennis Table' }} | MDHOME</title>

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
        radial-gradient(circle at 75% 10%, rgba(255,23,68,.18), transparent 32%),
        radial-gradient(circle at 10% 20%, rgba(255,23,68,.10), transparent 28%),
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
.thumb:first-child{border-color:#ff1744;box-shadow:0 0 0 1px rgba(255,23,68,.5)}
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
    background:linear-gradient(to top,rgba(0,0,0,.46),transparent 50%);
}
.tennis-ball{
    position:absolute;
    z-index:5;
    width:36px;
    height:36px;
    border-radius:50%;
    right:62px;
    top:66px;
    background:
        radial-gradient(circle at 35% 28%,#fff 0 8%,#eaff57 9% 58%,#b5d900 100%);
    box-shadow:0 0 34px rgba(234,255,87,.65);
    animation:tennisBallMove 4s ease-in-out infinite;
}
.tennis-ball:before{
    content:"";
    position:absolute;
    left:7px;
    top:3px;
    width:22px;
    height:30px;
    border-left:2px solid rgba(255,255,255,.75);
    border-radius:50%;
    transform:rotate(28deg);
}
@keyframes tennisBallMove{
    0%,100%{transform:translate(0,0) scale(1)}
    50%{transform:translate(-120px,120px) scale(.88)}
}
.pic-badges{
    position:absolute;
    left:22px;
    bottom:22px;
    right:22px;
    z-index:6;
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
.info{padding:18px 0}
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
    background:rgba(255,23,68,.10);
    border:1px solid rgba(255,23,68,.28);
    color:#ff5f78;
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
.month{font-size:39px;font-weight:950;color:#ff1744;letter-spacing:-.04em}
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
.buy{background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff;box-shadow:0 14px 40px rgba(255,23,68,.25)}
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
    background:rgba(255,23,68,.1);
    color:#ff5f78;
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
    font-size:38px;
    letter-spacing:-.04em;
}
.title p,.title a{color:rgba(255,255,255,.6);font-weight:800}
.specgrid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
}
.spec{
    padding:20px;
    border-radius:24px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
}
.spec strong{display:block;font-size:20px;margin-bottom:7px}
.spec span{color:rgba(255,255,255,.55);font-size:13px}
.installment-mini{
    margin-top:18px;
    padding:18px;
    border-radius:24px;
    background:rgba(255,23,68,.08);
    border:1px solid rgba(255,23,68,.18);
}
.installment-mini-title{font-weight:950;margin-bottom:14px}
.installment-mini-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;align-items:end}
.installment-mini-field label{display:block;color:rgba(255,255,255,.55);font-size:12px;font-weight:900;margin-bottom:7px}
.installment-mini-field input,.installment-mini-field select{
    width:100%;height:46px;border-radius:14px;border:1px solid rgba(255,255,255,.14);
    background:rgba(0,0,0,.25);color:#fff;padding:0 12px;font-weight:900;
}
.installment-mini-field select{color-scheme:dark}
.installment-mini-field select option{background:#141414;color:#fff}
.installment-mini-field select option:hover,
.installment-mini-field select option:focus,
.installment-mini-field select option:checked{background:#ff1744;color:#fff}
.installment-mini-result small{display:block;color:rgba(255,255,255,.55);font-size:12px;font-weight:900}
.installment-mini-result strong{font-size:20px;color:#ff5f78}
.installment-mini-note{margin-top:12px;color:rgba(255,255,255,.55);font-size:12px;line-height:1.5}
.reviews{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}
.review{
    padding:22px;
    border-radius:26px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
}
.review strong{display:block;margin-bottom:8px}
.review p{color:rgba(255,255,255,.62);line-height:1.55}
.related{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}
.related-card{
    border-radius:28px;
    overflow:hidden;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
}
.related-img{height:190px;background-size:cover;background-position:center}
.related-body{padding:18px}
.related-body h3{margin:0 0 8px;font-size:20px}
.related-body p{margin:0;color:rgba(255,255,255,.58);line-height:1.45}
.cta{
    margin:40px 0 80px;
    padding:34px;
    border-radius:34px;
    background:linear-gradient(135deg,#ff1744,#4b0715);
    box-shadow:0 30px 100px rgba(255,23,68,.18);
    display:flex;
    justify-content:space-between;
    gap:24px;
    align-items:center;
}
.cta h2{margin:0;font-size:34px;letter-spacing:-.04em}
.cta p{margin:8px 0 0;color:rgba(255,255,255,.72);line-height:1.5}
.cta .buy{
    width:320px;
    max-width:100%;
    margin:28px auto 0;
    background:#fff;
    color:#111;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    border:none;
    font-size:17px;
}
@media(max-width:900px){
    .wrap{padding:0 14px}
    .navlinks{display:none}
    .hero{grid-template-columns:1fr;gap:22px;padding:24px 0 30px}
    .gallery{grid-template-columns:1fr}
    .thumbs{order:2;flex-direction:row;overflow:auto}
    .thumb{min-width:72px}
    .mainpic{min-height:430px;border-radius:28px}
    .mainpic img{min-height:430px}
    .pic-badges{grid-template-columns:1fr;left:14px;right:14px;bottom:14px}
    .metrics{grid-template-columns:repeat(2,1fr)}
    .price-row{display:block}
    .banks,.actions,.benefits,.specgrid,.reviews,.related{grid-template-columns:1fr}
    .installment-mini-grid{grid-template-columns:1fr}
    .cta{display:block}
    .cta .btn{margin-top:18px}
}
</style>
</head>

<body>
@php
    $name = $product->name ?? 'MDHOME Pro Tennis Table';
    $price = $product->price ?? '1899₾';
    $month = $product->monthly_price ?? '59₾';
    $bog = $product->bog_monthly ?? '62₾';
    $credo = $product->credo_monthly ?? '57₾';
    $desc = $product->description ?? 'პრემიუმ ტენისის მაგიდა სახლისთვის, ოფისისთვის ან გასართობი სივრცისთვის. დასაკეცი სისტემა, ბორბლები და ძლიერი ჩარჩო.';
    $mainImage = $product->image
        ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image))
        : 'https://images.unsplash.com/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=1400&q=90';

    $gallery = [
        $mainImage,
        'https://images.unsplash.com/photo-1611251135345-18c56206b863?auto=format&fit=crop&w=1200&q=90',
        'https://images.unsplash.com/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=1200&q=90',
    ];
@endphp

<div class="page">
    <nav class="nav">
        <div class="navin">
            <a class="logo" href="/">MDHOME</a>
            <div class="navlinks">
                <a href="#specs">მონაცემები</a>
                <a href="#reviews">შეფასებები</a>
                <a href="#related">სხვა მოდელები</a>
            </div>
            <div class="navicons">
                <a class="iconbtn" href="/">⌂</a>
                <a class="iconbtn" href="#related">♡</a>
            </div>
        </div>
    </nav>

    <main class="wrap">
        <section class="hero">
            <div class="gallery">
                <div class="thumbs">
                    @foreach($gallery as $galleryImage)
                        <button class="thumb" type="button">
                            <img src="{{ $galleryImage }}" alt="" onclick="document.getElementById('mainProductImage').src=this.src">
                        </button>
                    @endforeach
                </div>

                <div class="mainpic">
                    <img id="mainProductImage" src="{{ $mainImage }}" alt="{{ $name }}">
                    <div class="tennis-ball"></div>
                    <div class="pic-badges">
                        <div class="pic-badge">Competition Surface</div>
                        <div class="pic-badge">Foldable Design</div>
                        <div class="pic-badge">Lock Wheels</div>
                    </div>
                </div>
            </div>

            <div class="info">
                <a class="back" href="/">← მთავარ გვერდზე დაბრუნება</a>
                <div class="tag">🏓 PRO TABLE TENNIS</div>
                <h1>{{ $name }}</h1>
                <p class="desc">{{ $desc }}</p>

                <div class="metrics">
                    <div class="metric"><strong>Indoor</strong><span>სახლი / ოფისი</span></div>
                    <div class="metric"><strong>Foldable</strong><span>დასაკეცი</span></div>
                    <div class="metric"><strong>Steel</strong><span>ძლიერი ჩარჩო</span></div>
                    <div class="metric"><strong>24 თვე</strong><span>განვადება</span></div>
                </div>

                <div class="buybox">
                    <div class="price-row">
                        <div>
                            <div class="small">განვადებით</div>
                            <div class="month">{{ $month }}</div>
                        </div>
                        <div>
                            <div class="small">სრული ფასი</div>
                            <div class="full">{{ $price }}</div>
                        </div>
                    </div>

                    <div class="banks">
                        <div class="bank tbc"><strong>TBC</strong><span>{{ $month }}</span><br><small>24 თვემდე</small></div>
                        <div class="bank bog"><strong>BOG</strong><span>{{ $bog }}</span><br><small>24 თვემდე</small></div>
                        <div class="bank credo"><strong>Credo</strong><span>{{ $credo }}</span><br><small>24 თვემდე</small></div>
                    </div>

                    <div class="actions">
                        <a class="btn buy" href="tel:500059926">შეკვეთა</a>
                        <a class="btn install" href="#installment">განვადება</a>
                    </div>

                    <div class="installment-mini" id="installment">
                        <div class="installment-mini-title">განვადების პატარა კალკულატორი</div>
                        <div class="installment-mini-grid">
                            <div class="installment-mini-field">
                                <label>თანხა</label>
                                <input id="installmentAmount" type="number" value="{{ preg_replace('/[^0-9]/', '', $price) ?: 1899 }}">
                            </div>
                            <div class="installment-mini-field">
                                <label>თვე</label>
                                <select id="installmentMonths">
                                    <option value="12">12 თვე</option>
                                    <option value="18">18 თვე</option>
                                    <option value="24" selected>24 თვე</option>
                                </select>
                            </div>
                            <div class="installment-mini-result">
                                <small>დაახლოებით</small>
                                <strong><span id="installmentResult">0₾</span> / თვეში</strong>
                            </div>
                        </div>
                        <div class="installment-mini-note">ზუსტი პირობები დამოკიდებულია ბანკის შეთავაზებაზე.</div>
                    </div>
                </div>
            </div>
        </section>

        <div class="benefits">
            <div class="benefit"><i>🏓</i><div><strong>საკლუბო შეგრძნება</strong><span>სტაბილური თამაში ყოველდღე</span></div></div>
            <div class="benefit"><i>▣</i><div><strong>კომპაქტური შენახვა</strong><span>იკეცება მარტივად</span></div></div>
            <div class="benefit"><i>●</i><div><strong>მარტივი გადაადგილება</strong><span>ბორბლები ფიქსაციით</span></div></div>
        </div>

        <section class="block" id="specs">
            <div class="title">
                <div>
                    <h2>პროდუქტის მონაცემები</h2>
                    <p>ტენისის მაგიდა აქტიური თამაშისთვის</p>
                </div>
            </div>

            <div class="specgrid">
                <div class="spec"><strong>Competition</strong><span>სათამაშო ზედაპირი</span></div>
                <div class="spec"><strong>Foldable</strong><span>დასაკეცი სისტემა</span></div>
                <div class="spec"><strong>Steel Frame</strong><span>მყარი ჩარჩო</span></div>
                <div class="spec"><strong>Lock Wheels</strong><span>ფიქსირებადი ბორბლები</span></div>
            </div>
        </section>

        <section class="block" id="reviews">
            <div class="title">
                <div>
                    <h2>შეფასებები</h2>
                    <p>როგორ გამოიყურება პროდუქტის ნდობის ბლოკი</p>
                </div>
            </div>

            <div class="reviews">
                <div class="review"><strong>⭐️⭐️⭐️⭐️⭐️ ოჯახისთვის იდეალურია</strong><p>დასაკეცი სისტემა ძალიან მოსახერხებელია და ოთახში დიდ ადგილს არ იკავებს.</p></div>
                <div class="review"><strong>⭐️⭐️⭐️⭐️⭐️ ოფისში დავდგით</strong><p>შესვენებებზე ძალიან კარგი გასართობია. ვიზუალურადაც პრემიუმ ჩანს.</p></div>
                <div class="review"><strong>⭐️⭐️⭐️⭐️⭐️ კარგი ხარისხია</strong><p>ჩარჩო მყარია, ბორბლები მარტივად გადაადგილებს და თამაში კომფორტულია.</p></div>
            </div>
        </section>

        <section class="block" id="related">
            <div class="title">
                <div>
                    <h2>სხვა მოდელები</h2>
                    <p>მსგავსი პრემიუმ პროდუქტები MDHOME-დან</p>
                </div>
            </div>

            <div class="related">
                <a class="related-card" href="/category/massage">
                    <div class="related-img" style="background-image:url('https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=900&q=90')"></div>
                    <div class="related-body"><h3>მასაჟორები</h3><p>Home Spa კატეგორია</p></div>
                </a>
                <a class="related-card" href="/product/x6-pro">
                    <div class="related-img" style="background-image:url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=900&q=90')"></div>
                    <div class="related-body"><h3>MDHOME X6 Pro</h3><p>სარბენი ბილიკი</p></div>
                </a>
                <a class="related-card" href="/">
                    <div class="related-img" style="background-image:url('https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=90')"></div>
                    <div class="related-body"><h3>სპორტული სივრცე</h3><p>ყველა პროდუქტი</p></div>
                </a>
            </div>
        </section>

        <section class="cta">
            <h2>შეუკვეთე ტენისის მაგიდა დღეს</h2>
            <p>დაგეხმარებით კონსულტაციაში, განვადებაში და მიწოდების ორგანიზებაში.</p>
            <a class="btn buy" href="tel:500059926">📞 დარეკვა 500 05 99 26</a>
        </section>
    </main>
</div>

<script>
function calcInstallment(){
    const amount = document.getElementById('installmentAmount');
    const months = document.getElementById('installmentMonths');
    const result = document.getElementById('installmentResult');
    if(!amount || !months || !result) return;
    const a = parseFloat(amount.value || 0);
    const m = parseFloat(months.value || 24);
    const monthly = Math.ceil((a * 1.12) / m);
    result.textContent = monthly + '₾';
}
document.addEventListener('DOMContentLoaded', function(){
    calcInstallment();
    const amount = document.getElementById('installmentAmount');
    const months = document.getElementById('installmentMonths');
    if(amount) amount.addEventListener('input', calcInstallment);
    if(months) months.addEventListener('change', calcInstallment);
});
</script>
@include('partials.auto-translate')
</body>
</html>
