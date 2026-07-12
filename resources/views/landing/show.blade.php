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

.hero{display:grid;grid-template-columns:1.2fr 1fr;gap:42px;align-items:start;padding:38px 0 60px}
.hero-photo-wrap{border-radius:38px;overflow:hidden;position:relative;border:1px solid rgba(255,255,255,.1);box-shadow:0 45px 130px rgba(0,0,0,.56)}
.hero-photo{width:100%;height:100%;min-height:640px;object-fit:cover;display:block}

.kicker{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(255,23,68,.12);border:1px solid rgba(255,23,68,.28);color:#ff6b83;font-size:12px;font-weight:1000;letter-spacing:.08em;margin-bottom:16px}
h1{font-size:clamp(32px,4vw,52px);line-height:1;letter-spacing:-2px;margin-bottom:20px}

.price-card{display:flex;align-items:baseline;gap:14px;flex-wrap:wrap;padding:20px 24px;border-radius:24px;background:linear-gradient(145deg,rgba(255,23,68,.16),rgba(255,255,255,.03));border:1px solid rgba(255,23,68,.28);margin-bottom:20px}
.price-old{font-size:17px;color:rgba(255,255,255,.45);text-decoration:line-through;font-weight:800}
.price-now{font-size:38px;color:#fff;font-weight:1000;letter-spacing:-1px}

.benefits{list-style:none;display:grid;gap:10px;margin-bottom:24px}
.benefits li{position:relative;padding-left:30px;color:rgba(255,255,255,.82);font-size:15px;font-weight:750;line-height:1.4}
.benefits li:before{content:"✓";position:absolute;left:0;top:0;width:20px;height:20px;border-radius:50%;background:rgba(255,23,68,.18);color:#ff6b83;font-weight:1000;font-size:12px;display:flex;align-items:center;justify-content:center}

.trust-block{margin-bottom:22px}
.trust-accent{width:26px;height:3px;border-radius:3px;background:linear-gradient(90deg,#ff1744,#ff6b83);margin-bottom:14px}
.trust-row{display:flex;align-items:flex-start;gap:13px;padding:11px 0;border-top:1px solid rgba(255,255,255,.08)}
.trust-row:first-child{border-top:0;padding-top:0}
.trust-row:last-child{padding-bottom:0}
.trust-icon{flex-shrink:0;width:21px;height:21px;margin-top:1px;border-radius:50%;background:rgba(255,23,68,.14);border:1px solid rgba(255,23,68,.3);display:flex;align-items:center;justify-content:center;color:#ff6b83}
.trust-icon svg{width:11px;height:11px;display:block}
.trust-text{font-size:14px;color:rgba(255,255,255,.78);line-height:1.5;font-weight:650;letter-spacing:.005em}
.leadform{padding:28px;border-radius:28px;background:linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.14);box-shadow:0 30px 90px rgba(0,0,0,.4)}
.leadform-title{font-size:22px;letter-spacing:-.6px;margin-bottom:18px;line-height:1.25}
.leadform-form{display:grid;gap:14px}
.leadform-row label{display:block;font-size:13px;color:rgba(255,255,255,.6);font-weight:900;margin-bottom:8px;letter-spacing:.02em}
.leadform-row input{width:100%;height:56px;border-radius:16px;padding:0 18px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.16);color:#fff;font-size:16px;outline:none;transition:.2s;font-family:inherit}
.leadform-row input::placeholder{color:rgba(255,255,255,.34)}
.leadform-row input:focus{border-color:#ff1744;box-shadow:0 0 0 4px rgba(255,23,68,.16)}
.leadform-row.has-error input{border-color:#ff4d4d}
.leadform-error{display:none;color:#ff8a9a;font-size:12.5px;font-weight:800;margin-top:7px}
.leadform-row.has-error .leadform-error{display:block}
.leadform-submit{width:100%;border:0;cursor:pointer;font-size:19px;margin-top:4px;height:64px;border-radius:18px;font-weight:1000;background:linear-gradient(135deg,#ff1744,#ff4d4d);color:#fff;box-shadow:0 18px 44px rgba(255,23,68,.35)}
.leadform-submit:disabled{opacity:.62;cursor:not-allowed}
.leadform-msg{margin-top:16px;text-align:center;font-weight:900;font-size:14.5px;display:none;padding:14px;border-radius:16px}
.leadform-msg.show{display:block}
.leadform-msg.success{display:block;color:#8CFFC0;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3)}
.leadform-msg.error{display:block;color:#ff9aa8;background:rgba(255,23,68,.1);border:1px solid rgba(255,23,68,.28)}
.leadform-call{display:block;text-align:center;margin-top:16px;color:rgba(255,255,255,.55);font-size:13.5px;font-weight:800}
.leadform-call:hover{color:#ff6b83}

.section{padding:60px 0}
.title{display:flex;justify-content:space-between;align-items:end;margin-bottom:22px;gap:20px}
.title h2{font-size:34px;letter-spacing:-1.2px}
.info-text{color:rgba(255,255,255,.68);line-height:1.75;font-size:16px;max-width:820px;margin-bottom:24px}
.spec-list{display:grid;grid-template-columns:repeat(2,1fr);gap:10px 20px}
.spec-row{display:flex;justify-content:space-between;gap:14px;padding:14px 18px;border-radius:16px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08)}
.spec-row span{color:rgba(255,255,255,.5);font-weight:800;font-size:13.5px}
.spec-row b{font-weight:900;font-size:13.5px}

.cta{margin:15px 0 80px;padding:42px;border-radius:38px;text-align:center;background:linear-gradient(135deg,#ff1744,#4b0715);box-shadow:0 35px 110px rgba(255,23,68,.2)}
.cta h2{font-size:38px;letter-spacing:-1.6px}
.cta p{color:#ffd9df;line-height:1.6;margin:12px auto 24px;max-width:680px}
.cta .btn{height:56px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-weight:1000;width:330px;max-width:100%;margin:auto;background:#fff;color:#111}

@media(max-width:900px){
    .wrap{padding:0 14px}
    .hero{grid-template-columns:1fr;padding:20px 0 40px;gap:24px}
    .hero-photo{min-height:340px}
    h1{letter-spacing:-1px}
    .price-card{padding:16px 20px}
    .price-now{font-size:30px}
    .leadform{padding:22px}
    .leadform-row input{height:54px;font-size:16px}
    .leadform-submit{height:60px;font-size:17px}
    .title{display:block}
    .title h2{font-size:26px}
    .spec-list{grid-template-columns:1fr}
    .cta{padding:26px 20px}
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
    $oldPrice = optional($product)->old_price;

    $subtitle = $landing->subtitle ?: optional($product)->short_description ?: optional($product)->description ?: null;

    $specs = [];
    if ($product && is_array($product->specs)) {
        foreach ($product->specs as $specKey => $specValue) {
            if ($specValue === '' || $specValue === null) {
                continue;
            }
            if (in_array(mb_strtolower((string) $specKey), ['active', 'featured'], true)) {
                continue;
            }
            $specs[$specKey] = $specValue;
        }
    }

    $benefits = array_values(array_filter([$landing->badge_1, $landing->badge_2, $landing->badge_3]));
    if (empty($benefits) && !empty($specs)) {
        foreach ($specs as $specKey => $specValue) {
            $benefits[] = $specKey . ': ' . $specValue;
            if (count($benefits) >= 3) {
                break;
            }
        }
    }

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
            <div class="hero-photo-wrap">
                <img class="hero-photo" loading="eager" decoding="async" src="{{ $hero }}" alt="{{ $landing->title }}">
            </div>

            <div>
                @if($landing->kicker)
                    <span class="kicker">{{ $landing->kicker }}</span>
                @endif

                <h1>{{ $landing->title }}</h1>

                <div class="price-card">
                    @if($oldPrice)
                        <span class="price-old">{{ $oldPrice }}</span>
                    @endif
                    <span class="price-now">{{ $price }}</span>
                </div>

                @if(!empty($benefits))
                <ul class="benefits">
                    @foreach($benefits as $benefit)
                        <li>{{ $benefit }}</li>
                    @endforeach
                </ul>
                @endif

                @if($landing->lead_form_enabled)
                <div class="trust-block">
                    <div class="trust-accent"></div>
                    @foreach($landing->leadFormDescriptionLines() as $line)
                        <div class="trust-row">
                            <span class="trust-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="trust-text">{{ $line }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="leadform" id="order">
                    <h2 class="leadform-title">{{ $landing->leadFormTitleText() }}</h2>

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

                        <button type="submit" class="leadform-submit" id="leadFormSubmit">
                            <span class="leadform-btn-text">{{ $landing->leadFormButtonDisplayText() }}</span>
                        </button>

                        <div class="leadform-msg" id="leadFormMsg" role="alert" aria-live="polite"></div>
                    </form>

                    <a class="leadform-call" href="tel:+995551399978">ან დაგვირეკეთ: 551 39 99 78</a>
                </div>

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
            </div>
        </section>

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

        @if($subtitle || !empty($specs))
        <section class="section" id="info">
            <div class="title">
                <div>
                    <h2>დამატებითი ინფორმაცია</h2>
                </div>
            </div>

            @if($subtitle)
                <p class="info-text">{{ $subtitle }}</p>
            @endif

            @if(!empty($specs))
            <div class="spec-list">
                @foreach($specs as $specKey => $specValue)
                    <div class="spec-row"><span>{{ $specKey }}</span><b>{{ $specValue }}</b></div>
                @endforeach
            </div>
            @endif
        </section>
        @endif

        <section class="cta">
            <h2>{{ $landing->title }}</h2>
            <p>დარეკეთ ან დატოვეთ განაცხადი და დაგეხმარებით საუკეთესო არჩევანის გაკეთებაში.</p>
            <a class="btn" href="tel:+995551399978">📞 დარეკვა +995 551 39 99 78</a>
        </section>
    </main>
</div>
@include('partials.auto-translate')
</body>
</html>
