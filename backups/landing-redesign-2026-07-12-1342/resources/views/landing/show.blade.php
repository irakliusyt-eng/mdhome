<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $landing->title }} | MDHOME</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;background:#030506;color:#fff}
a{text-decoration:none;color:inherit}
.page{min-height:100vh;background:radial-gradient(circle at 76% 8%,rgba(255,23,68,.22),transparent 32%),radial-gradient(circle at 10% 18%,rgba(255,23,68,.10),transparent 30%),#030506}
.wrap{max-width:1220px;margin:auto;padding:0 24px}
.nav{position:sticky;top:0;z-index:99;background:rgba(3,5,6,.74);backdrop-filter:blur(22px);border-bottom:1px solid rgba(255,255,255,.08)}
.navin{max-width:1220px;margin:auto;padding:18px 24px;display:flex;justify-content:space-between;align-items:center}
.logo{font-size:25px;font-weight:1000;letter-spacing:-1px}
.topbtn{padding:12px 18px;border-radius:999px;background:linear-gradient(135deg,#ff1744,#ff4d4d);font-weight:1000}
.hero{min-height:calc(100vh - 76px);display:grid;grid-template-columns:1.05fr .95fr;gap:42px;align-items:center;padding:52px 0}
.kicker{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(255,23,68,.12);border:1px solid rgba(255,23,68,.28);color:#ff6b83;font-size:12px;font-weight:1000;letter-spacing:.08em}
h1{font-size:clamp(42px,5vw,76px);line-height:.9;letter-spacing:-4px;margin:18px 0}
.lead{max-width:630px;color:rgba(255,255,255,.68);font-size:18px;line-height:1.7}
.visual{min-height:590px;border-radius:38px;overflow:hidden;position:relative;border:1px solid rgba(255,255,255,.1);box-shadow:0 45px 130px rgba(0,0,0,.56)}
.visual img{width:100%;height:100%;min-height:590px;object-fit:cover;display:block}
.visual:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.72),transparent 58%)}
.badges{position:absolute;left:22px;right:22px;bottom:22px;z-index:2;display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.badges span{padding:13px;border-radius:16px;background:rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(12px);text-align:center;font-weight:900}
.offer{margin-top:26px;padding:22px;border-radius:28px;background:linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.12)}
.price-row{display:flex;justify-content:space-between;gap:18px}
.small{color:rgba(255,255,255,.52);font-size:13px;font-weight:900}
.price{font-size:35px;color:#ff1744;font-weight:1000}
.month{font-size:34px;color:#fff;font-weight:1000}
.banks{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:16px}
.bank{padding:14px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)}
.bank b{display:block}.bank span{font-weight:1000;color:#ff6b83}
.actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}
.btn{height:56px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-weight:1000}
.buy{background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff}
.dark{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.11)}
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
.cta .btn{width:330px;max-width:100%;margin:auto;background:#fff;color:#111}
@media(max-width:900px){
    .wrap{padding:0 14px}.hero{grid-template-columns:1fr;padding:30px 0}
    .visual{min-height:420px}.visual img{min-height:420px}
    .badges,.banks,.actions,.features{grid-template-columns:1fr}
    .price-row{display:block}.title{display:block}.title h2{font-size:32px}.title p{margin-top:10px}
    h1{letter-spacing:-2px}
}
.leadform{margin:0 auto;padding:40px;border-radius:32px;max-width:640px;background:linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.12);box-shadow:0 35px 110px rgba(0,0,0,.35)}
.leadform-head h2{font-size:30px;letter-spacing:-1.2px;text-align:center}
.leadform-form{margin-top:22px;display:grid;gap:16px}
.leadform-row label{display:block;font-size:13px;color:rgba(255,255,255,.6);font-weight:900;margin-bottom:8px;letter-spacing:.02em}
.leadform-row input{width:100%;height:58px;border-radius:16px;padding:0 18px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.16);color:#fff;font-size:16px;outline:none;transition:.2s;font-family:inherit}
.leadform-row input::placeholder{color:rgba(255,255,255,.34)}
.leadform-row input:focus{border-color:#ff1744;box-shadow:0 0 0 4px rgba(255,23,68,.16)}
.leadform-row.has-error input{border-color:#ff4d4d}
.leadform-error{display:none;color:#ff8a9a;font-size:12.5px;font-weight:800;margin-top:7px}
.leadform-row.has-error .leadform-error{display:block}
.leadform-submit{width:100%;border:0;cursor:pointer;font-size:17px;margin-top:6px;height:60px}
.leadform-submit:disabled{opacity:.62;cursor:not-allowed}
.leadform-msg{margin-top:16px;text-align:center;font-weight:900;font-size:14.5px;display:none;padding:14px;border-radius:16px}
.leadform-msg.show{display:block}
.leadform-msg.success{display:block;color:#8CFFC0;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3)}
.leadform-msg.error{display:block;color:#ff9aa8;background:rgba(255,23,68,.1);border:1px solid rgba(255,23,68,.28)}
@media(max-width:900px){
    .leadform{padding:24px;border-radius:24px}
    .leadform-head h2{font-size:24px}
    .leadform-row input{height:54px;font-size:16px}
    .leadform-submit{height:56px}
}
#reviews{padding:52px 0}
#reviews .title h2{margin:0;font-size:30px;letter-spacing:-.04em}
#reviews .title a{color:rgba(255,255,255,.62);font-size:14px}
#reviews .reviews{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
#reviews .review{min-height:230px;padding:26px;border-radius:26px;background:linear-gradient(145deg,rgba(255,255,255,.08),rgba(255,255,255,.025));border:1px solid rgba(255,255,255,.1)}
#reviews .stars{color:#16f3ff;letter-spacing:3px;margin-bottom:18px}
#reviews .quote{font-size:15px;line-height:1.65;color:rgba(255,255,255,.72);margin-bottom:24px}
#reviews .person{display:flex;align-items:center;gap:12px}
#reviews .avatar{width:43px;height:43px;border-radius:50%;background:linear-gradient(135deg,#eee,#777)}
#reviews .person strong{display:block;font-size:15px}
#reviews .person span{color:rgba(255,255,255,.48);font-size:12px}
@media(max-width:980px){
    #reviews .reviews{grid-template-columns:1fr}
}
</style>
</head>
<body>
@php
    $product = $landing->product;

    $hero = $landing->hero_image ?: optional($product)->image;
    if ($hero && !str_starts_with($hero, 'http')) {
        $hero = asset('storage/'.$hero);
    }
    if (!$hero) {
        $hero = 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1400&q=90';
    }

    $price = optional($product)->price ?: 'ფასი შეთანხმებით';
    $month = optional($product)->monthly_price ?: '—';
    $tbc = optional($product)->tbc_monthly ?: $month;
    $bog = optional($product)->bog_monthly ?: $month;
    $credo = optional($product)->credo_monthly ?: $month;
    $numericPrice = $product ? \App\Models\Product::parsePriceString($product->price) : null;

    $subtitle = $landing->subtitle ?: optional($product)->short_description ?: optional($product)->description ?: null;
    $badges = array_filter([
        $landing->badge_1 ?: 'Premium',
        $landing->badge_2 ?: 'Installment',
        $landing->badge_3 ?: 'MDHOME',
    ]);
    $reviews = $landing->resolvedReviews();
@endphp

<div class="page">
    <nav class="nav">
        <div class="navin">
            <a class="logo" href="/">MDHOME</a>
            <a class="topbtn" href="#order">{{ $landing->cta_text ?: 'შეკვეთა' }}</a>
        </div>
    </nav>

    <main class="wrap">
        <section class="hero">
            <div>
                <span class="kicker">{{ $landing->kicker ?: strtoupper($landing->template) }}</span>
                <h1>{{ $landing->title }}</h1>
                @if($subtitle)
                    <p class="lead">{{ $subtitle }}</p>
                @endif

                <div class="offer" id="order">
                    <div class="price-row">
                        <div>
                            <div class="small">ფასი</div>
                            <div class="price">{{ $price }}</div>
                        </div>
                        <div>
                            <div class="small">თვეში</div>
                            <div class="month">{{ $month }}</div>
                        </div>
                    </div>

                    <div class="banks">
                        <div class="bank"><b>TBC</b><span>{{ $tbc }}</span></div>
                        <div class="bank"><b>BOG</b><span>{{ $bog }}</span></div>
                        <div class="bank"><b>Credo</b><span>{{ $credo }}</span></div>
                    </div>

                    <div class="actions">
                        <a class="btn buy" href="tel:+995551399978">{{ $landing->cta_text ?: 'შეკვეთა' }}</a>
                        @if($product)
                            <a class="btn dark" href="{{ route('product.show', $product->slug) }}">პროდუქტის გვერდი</a>
                        @else
                            <a class="btn dark" href="/products">ყველა პროდუქტი</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="visual">
                <img loading="lazy" decoding="async" src="{{ $hero }}" alt="{{ $landing->title }}">
                <div class="badges">
                    @foreach($badges as $badge)
                        <span>{{ $badge }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        @if($numericPrice)
        <section class="section" id="calculator">
            <div class="title">
                <div>
                    <h2>განვადების კალკულატორი</h2>
                </div>
            </div>

            @include('partials.installment-calculator', ['price' => $numericPrice, 'accent' => '#ff1744', 'accentText' => '#fff'])
        </section>
        @endif

        @if($landing->lead_form_enabled)
        <section class="section" style="padding-top:0">
            <div class="leadform">
                <div class="leadform-head">
                    <h2>{{ $landing->leadFormTitleText() }}</h2>
                </div>

                <form id="leadForm" class="leadform-form" novalidate>
                    @csrf
                    <input type="hidden" name="landing_page_id" value="{{ $landing->id }}">
                    <input type="hidden" name="page_url" value="{{ url()->current() }}">

                    <div class="leadform-row">
                        <label for="lead_name">სახელი</label>
                        <input type="text" id="lead_name" name="name" required maxlength="255" placeholder="თქვენი სახელი" autocomplete="name">
                        <div class="leadform-error"></div>
                    </div>

                    <div class="leadform-row">
                        <label for="lead_phone">ტელეფონის ნომერი</label>
                        <input type="tel" id="lead_phone" name="phone" required placeholder="5XXXXXXXX ან +9955XXXXXXXX" inputmode="tel" autocomplete="tel">
                        <div class="leadform-error"></div>
                    </div>

                    <button type="submit" class="btn buy leadform-submit" id="leadFormSubmit">
                        <span class="leadform-btn-text">{{ $landing->leadFormButtonDisplayText() }}</span>
                    </button>

                    <div class="leadform-msg" id="leadFormMsg" role="alert" aria-live="polite"></div>
                </form>
            </div>
        </section>

        <script>
        (function () {
            var form = document.getElementById('leadForm');
            if (!form) return;

            var submitBtn = document.getElementById('leadFormSubmit');
            var btnTextEl = submitBtn.querySelector('.leadform-btn-text');
            var msgEl = document.getElementById('leadFormMsg');
            var nameInput = document.getElementById('lead_name');
            var phoneInput = document.getElementById('lead_phone');
            var phoneRegex = /^(\+995)?5\d{8}$/;
            var originalBtnText = btnTextEl.textContent;
            var submitting = false;
            var submitted = false;

            function setFieldError(input, message) {
                var row = input.closest('.leadform-row');
                var errorEl = row.querySelector('.leadform-error');
                if (message) {
                    row.classList.add('has-error');
                    errorEl.textContent = message;
                } else {
                    row.classList.remove('has-error');
                    errorEl.textContent = '';
                }
            }

            function validate(phone) {
                var valid = true;

                if (!nameInput.value.trim()) {
                    setFieldError(nameInput, 'გთხოვთ მიუთითოთ სახელი');
                    valid = false;
                } else {
                    setFieldError(nameInput, null);
                }

                if (!phone) {
                    setFieldError(phoneInput, 'გთხოვთ მიუთითოთ ტელეფონის ნომერი');
                    valid = false;
                } else if (!phoneRegex.test(phone)) {
                    setFieldError(phoneInput, 'მიუთითეთ ქართული ნომერი: 5XXXXXXXX ან +9955XXXXXXXX');
                    valid = false;
                } else {
                    setFieldError(phoneInput, null);
                }

                return valid;
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                if (submitting || submitted) return;

                var phone = phoneInput.value.trim().replace(/[\s-]+/g, '');

                if (!validate(phone)) return;

                submitting = true;
                submitBtn.disabled = true;
                btnTextEl.textContent = 'იგზავნება...';
                msgEl.className = 'leadform-msg';
                msgEl.textContent = '';

                var formData = new FormData(form);
                formData.set('phone', phone);
                formData.set('name', nameInput.value.trim());

                var token = form.querySelector('input[name="_token"]').value;

                fetch('{{ route("landing-leads.store") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    submitting = false;

                    if (result.ok) {
                        submitted = true;
                        msgEl.textContent = result.data.message || '{{ $landing->leadFormSuccessDisplayText() }}';
                        msgEl.className = 'leadform-msg show success';
                        btnTextEl.textContent = 'გაგზავნილია ✓';
                        nameInput.disabled = true;
                        phoneInput.disabled = true;
                    } else {
                        submitBtn.disabled = false;
                        btnTextEl.textContent = originalBtnText;

                        var errors = (result.data && result.data.errors) || {};
                        if (errors.name) setFieldError(nameInput, errors.name[0]);
                        if (errors.phone) setFieldError(phoneInput, errors.phone[0]);

                        msgEl.textContent = (result.data && result.data.message) || 'დაფიქსირდა შეცდომა. გთხოვთ სცადოთ თავიდან.';
                        msgEl.className = 'leadform-msg show error';
                    }
                })
                .catch(function () {
                    submitting = false;
                    submitBtn.disabled = false;
                    btnTextEl.textContent = originalBtnText;
                    msgEl.textContent = 'კავშირის შეცდომა. გთხოვთ სცადოთ თავიდან.';
                    msgEl.className = 'leadform-msg show error';
                });
            });
        })();
        </script>
        @endif

        @if($landing->reviews_enabled)
        <section class="block" id="reviews">
            <div class="title">
                <h2>{{ $landing->reviewsTitleText() }}</h2>
                <a href="{{ $product ? '/product/'.$product->slug : route('products.index') }}">სხვა მოდელები →</a>
            </div>

            <div class="reviews">
                @forelse($reviews as $review)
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
        @endif

        <section class="cta">
            <h2>{{ $landing->title }}</h2>
            @if($subtitle)
                <p>{{ $subtitle }}</p>
            @endif
            <a class="btn" href="tel:+995551399978">📞 დარეკვა +995 551 39 99 78</a>
        </section>
    </main>
</div>
@include('partials.auto-translate')
</body>
</html>
