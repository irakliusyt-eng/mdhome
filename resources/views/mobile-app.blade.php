<div class="xapp">
    <div class="xapp-shell">

        <div class="xmobile-lang-switcher">
            <a class="{{ app()->getLocale() === 'ka' ? 'active' : '' }}" href="{{ route('lang.switch','ka') }}">KA</a>
            <a class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('lang.switch','en') }}">EN</a>
            <a class="{{ app()->getLocale() === 'ru' ? 'active' : '' }}" href="{{ route('lang.switch','ru') }}">RU</a>
        </div>


        <div class="xapp-stories">
            <button class="xstory" data-title="X6 Pro" data-price="79₾ / {{ __("messages.month_short") }}" data-img="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90" data-link="/product/x6-pro">
                <img src="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=300&q=85">
                <span>X6 Pro</span>
            </button>
            <button class="xstory" data-title="X3 Home" data-price="69₾ / {{ __("messages.month_short") }}" data-img="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=90" data-link="/product/x3-home">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=300&q=85">
                <span>X3 Home</span>
            </button>
            <button class="xstory" data-title="M1 Compact" data-price="59₾ / {{ __("messages.month_short") }}" data-img="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=90" data-link="/product/m1">
                <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=300&q=85">
                <span>M1</span>
            </button>
            <button class="xstory" data-title="Massage Chair" data-price="{{ __("messages.slide2_installment") }}" data-img="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=1200&q=90" data-link="#other">
                <img src="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=300&q=85">
                <span>Massage</span>
            </button>

            @php
                $mobileExtraStories = DB::table('stories')
                    ->where('is_active', 1)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();
            @endphp

            @foreach($mobileExtraStories as $mobileStory)
                <button class="xstory"
                    data-title="{{ $mobileStory->title }}"
                    data-price="{{ $mobileStory->subtitle ?: 'Story' }}"
                    data-img="{{ $mobileStory->image ?: 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90' }}"
                    data-link="{{ $mobileStory->button_url ?: '#' }}">
                    <img src="{{ $mobileStory->image ?: 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=300&q=85' }}">
                    <span>{{ $mobileStory->title }}</span>
                </button>
            @endforeach
        </div>

        @php
            $mobileHeroBgSlide = \App\Models\HomepageSlide::where('is_active', 1)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            $mobileHeroProduct = null;

            if ($mobileHeroBgSlide && $mobileHeroBgSlide->product_1_id) {
                $mobileHeroProduct = \App\Models\Product::where('is_active', 1)
                    ->where('id', $mobileHeroBgSlide->product_1_id)
                    ->first();
            }

            $mobileHeroBg = $mobileHeroProduct && $mobileHeroProduct->image
                ? (str_starts_with($mobileHeroProduct->image, 'http') ? $mobileHeroProduct->image : asset('storage/' . $mobileHeroProduct->image))
                : 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90';

            $mobileHeroLink = $mobileHeroProduct && $mobileHeroProduct->slug
                ? '/product/' . $mobileHeroProduct->slug
                : '/product/x6-pro';
        @endphp

        <section class="xhero" style="--xhero-bg:url('{{ $mobileHeroBg }}')">
            <div class="xhero-content">
                
                
                <a href="{{ route('products.index', ['category' => 'treadmills']) }}">{{ __("messages.mobile_hero_view_treadmills") }}</a>
            </div>
        </section>

        <div class="xtitle" id="treadmills">
            <h2>{{ __("messages.mobile_popular_title") }}</h2>
            <a href="#treadmills">{{ __("messages.mobile_all") }}</a>
        </div>

        @php
            $mobileHeroSlide = \App\Models\HomepageSlide::where('is_active', 1)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            $mobileSlideProductIds = $mobileHeroSlide
                ? collect([
                    $mobileHeroSlide->product_1_id,
                    $mobileHeroSlide->product_2_id,
                    $mobileHeroSlide->product_3_id,
                    $mobileHeroSlide->product_4_id,
                ])->filter()->values()->all()
                : [];

            $mobileProducts = count($mobileSlideProductIds)
                ? \App\Models\Product::whereIn('id', $mobileSlideProductIds)
                    ->where('is_active', 1)
                    ->get()
                    ->sortBy(function ($product) use ($mobileSlideProductIds) {
                        return array_search($product->id, $mobileSlideProductIds);
                    })
                    ->values()
                : \App\Models\Product::where('is_active', 1)
                    ->where('category_key', 'treadmills')
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->take(6)
                    ->get();
        @endphp

        <div class="xproducts">
            @forelse($mobileProducts as $product)
                @php
                    $mobileProductImage = $product->image;

                    if ($mobileProductImage && !str_starts_with($mobileProductImage, 'http')) {
                        $mobileProductImage = asset('storage/'.$mobileProductImage);
                    }

                    if (!$mobileProductImage) {
                        $mobileProductImage = 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90';
                    }
                @endphp

                <a href="/product/{{ $product->slug }}" class="xproduct" style="--img:url('{{ $mobileProductImage }}')">
                    <small>{{ $product->category_key === 'treadmills' ? 'Treadmill' : 'MDHOME' }}</small>
                    <div>
                        <h3>{{ $product->localized_name }}</h3>
                        <b>{{ $product->monthly_price ?: $product->price }} / {{ __("messages.month_short") }}</b>
                        <div class="xproduct-actions">
                            <span>{{ __("messages.story_buy") }}</span>
                            <em>{{ __("messages.story_installment") }}</em>
                        </div>
                    </div>
                </a>
            @empty
                <a href="/product/x6-pro" class="xproduct" style="--img:url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90')">
                    <small>{{ __("messages.mobile_product_badge_1") }}</small>
                    <div>
                        <h3>X6 Pro</h3>
                        <b>79₾ / {{ __("messages.month_short") }}</b>
                        <div class="xproduct-actions"><span>{{ __("messages.story_buy") }}</span><em>{{ __("messages.story_installment") }}</em></div>
                    </div>
                </a>
            @endforelse
        </div>

        <section class="xfinance" id="xfinance">
            <small>{{ __("messages.mobile_installment_kicker") }}</small>
            <h2>{{ __("messages.mobile_installment_title") }}</h2>
            <p>{{ __("messages.mobile_installment_text") }}</p>

            <div class="xbank-tabs">
                <button type="button" class="xbank active" data-bank="tbc" data-rate="1.18"><strong>TBC</strong><span>{{ __("messages.mobile_bank_tbc") }}</span></button>
                <button type="button" class="xbank" data-bank="bog" data-rate="1.22"><strong>BOG</strong><span>{{ __("messages.mobile_bank_bog") }}</span></button>
                <button type="button" class="xbank" data-bank="credo" data-rate="1.26"><strong>Credo</strong><span>{{ __("messages.mobile_bank_credo") }}</span></button>
            </div>

            <div class="xloan-box tbc" id="xLoanBox">
                <div class="xloan-fields">
                    <label><span>{{ __("messages.mobile_loan_price") }}</span><input type="number" id="xLoanPrice" value="1899"></label>
                    <label><span>{{ __("messages.mobile_loan_month") }}</span>
                        <select id="xLoanMonths">
                            <option value="12">12</option>
                            <option value="18">18</option>
                            <option value="24" selected>24</option>
                            <option value="36">36</option>
                        </select>
                    </label>
                </div>

                <div class="xloan-result">
                    <span>{{ __("messages.mobile_per_month") }}</span>
                    <b id="xLoanMonthly">0₾</b>
                    <small id="xLoanBank">TBC {{ __("messages.installment_word") }}</small>
                </div>
            </div>
        </section>

        <section class="md-workout-tracker" id="workout">
            <div class="mdw-top">
                <span>{{ __("messages.mobile_tracker_kicker") }}</span>
                <h2>{{ __("messages.mobile_tracker_title") }}</h2>
                <p>{{ __("messages.mobile_tracker_text") }}</p>
            </div>

            <div class="mdw-display">
                <div class="mdw-time" id="mdwTime">00:00</div>

                <div class="mdw-stats">
                    <div><b id="mdwCalories">0</b><small>{{ __("messages.dfc_calories") }}</small></div>
                    <div><b id="mdwDistance">0.00</b><small>{{ __("messages.dfc_km") }}</small></div>
                    <div><b id="mdwSpeedView">4.5</b><small>{{ __("messages.dfc_kmh") }}</small></div>
                </div>

                <div class="mdw-fields">
                    <label>
                        <span>{{ __("messages.dfc_weight") }}</span>
                        <input type="number" id="mdwWeight" value="90" min="40" max="180">
                    </label>
                    <label>
                        <span>{{ __("messages.dfc_speed") }}</span>
                        <input type="number" id="mdwSpeed" value="4.5" min="1" max="14" step="0.5">
                    </label>
                </div>

                <div class="mdw-buttons">
                    <button type="button" id="mdwStart">{{ __("messages.dfc_start") }}</button>
                    <button type="button" id="mdwPause">{{ __("messages.dfc_pause") }}</button>
                    <button type="button" id="mdwReset">{{ __("messages.dfc_reset") }}</button>
                </div>

                <div class="md-goal-box">
                    <div class="md-goal-head">
                        <span>{{ __("messages.dfc_goal_label") }}</span>
                        <b><em id="mdwGoalNow">0</em>/<em id="mdwGoalTargetView">300</em> {{ __("messages.dfc_calories") }}</b>
                    </div>
                    <div class="md-goal-track">
                        <i id="mdwGoalBar"></i>
                    </div>
                    <label class="md-goal-edit">
    <span>{{ __("messages.mobile_tracker_goal") }}</span>
    <input type="number" id="mdwGoalInput" value="300" min="100" max="900" step="50">
</label>
<small id="mdwGoalText">{{ __("messages.mobile_tracker_goal_start") }}</small>
                </div>

                <div class="mdw-note" id="mdwNote">
                    {{ __("messages.mobile_tracker_ready") }}
                </div>
            </div>
        </section>

        
        <section class="md-deficit-planner" id="deficit">
            <div class="mdp-head">
                <span>{{ __("messages.mobile_deficit_kicker") }}</span>
                <h2>{{ __("messages.mobile_deficit_title") }}</h2>
                <p>{{ __("messages.mobile_deficit_text") }}</p>
            </div>

            <div class="mdp-card">
                <div class="mdp-fields">
                    <label><span>{{ __("messages.dfc_weight") }}</span><input id="mdpWeight" type="number" value="100"></label>
                    <label><span>{{ __("messages.mobile_deficit_height") }}</span><input id="mdpHeight" type="number" value="170"></label>
                    <label><span>{{ __("messages.mobile_deficit_age") }}</span><input id="mdpAge" type="number" value="28"></label>
                    <label><span>{{ __("messages.mobile_deficit_goal_month") }}</span><input id="mdpGoal" type="number" value="3" min="1" max="10" step="0.5"></label>
                </div>

                <button type="button" id="mdpCalc">{{ __("messages.mobile_deficit_calculate") }}</button>

                <div class="mdp-result" id="mdpResult">
                    {{ __("messages.mobile_deficit_empty") }}
                </div>
            </div>
        </section>

        
        <section class="md-app-v2" id="app-v2">
            <div class="mdv2-head">
                <span>{{ __("messages.mobile_assistant_kicker") }}</span>
                <h2>{{ __("messages.mobile_assistant_title") }}</h2>
                <p>{{ __("messages.mobile_assistant_text") }}</p>
            </div>

            <div class="mdv2-grid">
                <div class="mdv2-card mdv2-summary">
                    <small>{{ __("messages.mobile_assistant_summary") }}</small>
                    <h3 id="mdv2SummaryTitle">{{ __("messages.mobile_assistant_summary_empty_title") }}</h3>
                    <p id="mdv2SummaryText">{{ __("messages.mobile_assistant_summary_empty_text") }}</p>
                </div>

                <div class="mdv2-card mdv2-match">
                    <small>{{ __("messages.dfc_product_match") }}</small>
                    <h3 id="mdv2Product">X3 Home</h3>
                    <p id="mdv2ProductText">{{ __("messages.mobile_assistant_product_x3") }}</p>
                    <a href="/product/x3-home" id="mdv2ProductLink">{{ __("messages.mobile_assistant_product_btn") }}</a>
                </div>

                <div class="mdv2-card mdv2-challenge">
                    <small>{{ __("messages.mobile_assistant_challenge") }}</small>
                    <h3>{{ __("messages.mobile_assistant_challenge_title") }}</h3>
                    <div class="mdv2-challengebar"><i id="mdv2ChallengeBar"></i></div>
                    <p id="mdv2ChallengeText">{{ __("messages.mobile_assistant_challenge_text") }}</p>
                </div>

                <div class="mdv2-card mdv2-weight">
                    <small>{{ __("messages.mobile_assistant_weight_goal") }}</small>
                    <div class="mdv2-weight-fields">
                        <label><span>{{ __("messages.mobile_assistant_now") }}</span><input type="number" id="mdv2NowWeight" value="100"></label>
                        <label><span>{{ __("messages.mobile_tracker_goal") }}</span><input type="number" id="mdv2GoalWeight" value="95"></label>
                    </div>
                    <div class="mdv2-weightbar"><i id="mdv2WeightBar"></i></div>
                    <p id="mdv2WeightText">{{ __("messages.mobile_assistant_weight_left_default") }}</p>
                </div>

                
            </div>
        </section>

        @php
            $mobileOtherCategories = \App\Models\OtherCategory::with(['product', 'mobileProduct'])
                ->where('is_active', 1)
                ->get()
                ->keyBy('key');

            $mobileCatData = function ($key, $fallbackImage, $fallbackLink) use ($mobileOtherCategories) {
                $category = $mobileOtherCategories->get($key);
                $product = $category ? ($category->mobileProduct ?: $category->product) : null;

                $image = $product && $product->image
                    ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image))
                    : $fallbackImage;

                $link = $product && $product->slug
                    ? '/product/' . $product->slug
                    : $fallbackLink;

                return ['image' => $image, 'link' => $link];
            };

            $mobileMassageCat = $mobileCatData('massage', 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=90', '#massage');
            $mobileBilliardCat = $mobileCatData('billiard', 'https://images.unsplash.com/photo-1601645191163-3fc0d5d64e35?auto=format&fit=crop&w=1200&q=90', '#billiard');
            $mobileBasketballCat = $mobileCatData('basketball', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=1200&q=90', '#basketball');
        @endphp

        <section class="xpremium-cats" id="other">
            <div class="xcat-head">
                <small>{{ __("messages.mobile_collection_kicker") }}</small>
                <h2>{{ __("messages.mobile_collection_title") }}</h2>
                <p>{{ __("messages.mobile_collection_text") }}</p>
            </div>

            <div class="xcat-grid">
                <a href="{{ $mobileMassageCat['link'] }}" class="xcat-card xcat-massage" style="--cat-img:url('{{ $mobileMassageCat['image'] }}')">
                    <span>{{ __("messages.mobile_collection_massage_kicker") }}</span>
                    <h3>{{ __("messages.other_massage_title") }}</h3>
                    <p>{{ __("messages.mobile_collection_massage_text") }}</p>
                    <b>{{ __("messages.mobile_collection_view") }}</b>
                </a>

                <a href="{{ $mobileBilliardCat['link'] }}" class="xcat-card xcat-game" style="--cat-img:url('{{ $mobileBilliardCat['image'] }}')">
                    <span>{{ __("messages.mobile_collection_game_kicker") }}</span>
                    <h3>{{ __("messages.other_billiard_title") }}</h3>
                    <p>{{ __("messages.mobile_collection_billiard_text") }}</p>
                    <b>{{ __("messages.mobile_collection_view") }}</b>
                </a>

                <a href="{{ $mobileBasketballCat['link'] }}" class="xcat-card xcat-sport" style="--cat-img:url('{{ $mobileBasketballCat['image'] }}')">
                    <span>{{ __("messages.mobile_collection_sport_kicker") }}</span>
                    <h3>{{ __("messages.other_basketball_title") }}</h3>
                    <p>{{ __("messages.mobile_collection_basketball_text") }}</p>
                    <b>{{ __("messages.mobile_collection_view") }}</b>
                </a>
            </div>
        </section>


        <!-- Mobile Fitness Journal -->
        @if(isset($latestNews) && $latestNews->count())
        <section class="xmobile-journal">
            <div class="xmobile-journal-head">
                <span>{{ __("messages.mobile_news_kicker") }}</span>
                <h2>{{ __("messages.mobile_news_title") }}</h2>
                <p>{{ __("messages.mobile_news_text") }}</p>
            </div>

            <div class="xmobile-journal-list">
                @foreach($latestNews->take(3) as $item)
                    @php
                        $mNewsImg = $item->image
                            ? (str_starts_with($item->image, 'http') ? $item->image : asset('storage/'.$item->image))
                            : 'https://images.unsplash.com/photo-1571019613914-85f342c6a11e?auto=format&fit=crop&w=900&q=90';
                    @endphp
                    <a href="{{ route('news.show', $item->slug) }}" class="xmobile-journal-card" style="text-decoration:none;color:inherit;">
                        <div class="xmobile-journal-img" style="background-image:url('{{ $mNewsImg }}')"></div>
                        <div>
                            <span>{{ $item->is_featured ? 'FEATURED' : 'MDHOME JOURNAL' }}</span>
                            <h3>{{ $item->localized_title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->localized_excerpt ?: $item->localized_content, 90) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif
        <!-- /Mobile Fitness Journal -->

    </div>

    <nav class="xapp-nav">
        <a href="#" class="active">
            <svg viewBox="0 0 24 24"><path d="M3 11.5 12 4l9 7.5V21h-6v-6H9v6H3v-9.5Z"/></svg>
            <span>{{ __("messages.mobile_nav_home") }}</span>
        </a>

        <a href="{{ route('products.index') }}">
            <svg viewBox="0 0 24 24"><path d="M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z"/></svg>
            <span>{{ __("messages.mobile_nav_products") }}</span>
        </a>

        <a href="#installment">
            <svg viewBox="0 0 24 24"><path d="M3 6.5A2.5 2.5 0 0 1 5.5 4h13A2.5 2.5 0 0 1 21 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 17.5v-11Zm2 2.5h14V7H5v2Zm2 5v2h5v-2H7Z"/></svg>
            <span>{{ __("messages.mobile_nav_installment") }}</span>
        </a>

        <a href="#" id="openMobileContactModal">
            <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3 1 .3 2 .5 3.1.5.7 0 1.3.6 1.3 1.3V20c0 .7-.6 1.3-1.3 1.3C10.3 21.3 2.7 13.7 2.7 4.3 2.7 3.6 3.3 3 4 3h3.3c.7 0 1.3.6 1.3 1.3 0 1.1.2 2.1.5 3.1.1.4 0 .9-.3 1.2l-2.2 2.2Z"/></svg>
            <span>{{ __("messages.mobile_nav_contact") }}</span>
        </a>
    </nav>
</div>

<style>
.xapp{display:none}

@media(max-width:768px){
    body{background:#02070b!important;overflow-x:hidden!important}
    body > header, body > section, body > footer{display:none!important}

    .xapp{display:block!important;min-height:100vh;color:#fff;font-family:-apple-system,BlinkMacSystemFont,"Inter",Arial,sans-serif;background:radial-gradient(circle at 20% -10%,rgba(0,212,255,.28),transparent 32%),linear-gradient(180deg,#061018,#010305)}
    .xapp-shell{padding:14px 16px 108px}

    .xapp-stories{display:flex;gap:14px;overflow-x:auto;padding:6px 0 20px;scrollbar-width:none}
    .xapp-stories::-webkit-scrollbar,.xproducts::-webkit-scrollbar{display:none}
    .xstory{flex:0 0 auto;width:76px;border:0;background:none;color:#fff;text-align:center;padding:0}
    .xstory img{width:72px;height:72px;border-radius:50%;object-fit:cover;padding:3px;background:linear-gradient(#02070b,#02070b) padding-box,linear-gradient(135deg,#fff,#00d4ff,#0066ff) border-box;border:2px solid transparent}
    .xstory span{display:block;margin-top:7px;font-size:11px;font-weight:900;color:rgba(255,255,255,.7)}

    .xhero{min-height:500px;border-radius:42px;padding:20px;display:flex;flex-direction:column;justify-content:flex-end;background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.96)),var(--xhero-bg) center/cover;border:1px solid rgba(0,212,255,.18);box-shadow:0 40px 110px rgba(0,0,0,.6)}
    .xisland{width:max-content;margin:0 auto;padding:10px 16px;border-radius:999px;background:rgba(0,212,255,.13);border:1px solid rgba(0,212,255,.22);font-size:12px;font-weight:900}
    .xhero-content small{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(0,212,255,.13);font-size:11px;font-weight:900;margin-bottom:14px}
    .xhero h1{font-size:44px;line-height:.9;letter-spacing:-2.4px;margin:0;color:#fff}
    .xhero p{color:rgba(255,255,255,.72);line-height:1.55;font-size:15px;margin:16px 0 20px}
    .xhero a{height:56px;border-radius:999px;background:linear-gradient(135deg,#e9fbff,#7de8ff);color:#031018;display:flex;align-items:center;justify-content:center;font-weight:900;text-decoration:none}

    .xtitle{display:flex;align-items:end;justify-content:space-between;margin:26px 0 14px}
    .xtitle h2{margin:0;font-size:27px;letter-spacing:-1px}
    .xtitle a{color:#7de8ff;font-size:12px;font-weight:900}

    .xproducts{display:flex;gap:14px;overflow-x:auto;margin:0 -16px 28px;padding:0 16px 8px;scroll-snap-type:x mandatory}
    .xproduct{min-width:84%;height:285px;border-radius:36px;padding:18px;display:flex;flex-direction:column;justify-content:space-between;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.94)),var(--img) center/cover;color:#fff;text-decoration:none;border:1px solid rgba(0,212,255,.16);scroll-snap-align:center}
    .xproduct small{width:max-content;padding:8px 13px;border-radius:999px;background:rgba(0,212,255,.16);border:1px solid rgba(0,212,255,.22);backdrop-filter:blur(12px);font-size:11px;font-weight:900;letter-spacing:.6px;text-transform:uppercase;color:#eafbff}
    .xproduct h3{max-width:92%;font-size:26px;line-height:1.08;margin:0 0 10px;letter-spacing:-.8px;text-shadow:0 8px 26px rgba(0,0,0,.55)}
    .xproduct b{display:inline-flex;width:max-content;padding:7px 12px;border-radius:999px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.16);backdrop-filter:blur(12px);font-size:17px;font-weight:900;color:#fff}
    .xproduct-actions{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:13px}
    .xproduct-actions span,.xproduct-actions em{height:42px;border-radius:999px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:900;font-style:normal}
    .xproduct-actions span{background:#fff;color:#061018}
    .xproduct-actions em{background:rgba(0,212,255,.16);color:#dffbff;border:1px solid rgba(0,212,255,.24)}

    .xfinance{border-radius:38px;padding:22px;background:linear-gradient(145deg,rgba(0,212,255,.09),rgba(255,255,255,.035));border:1px solid rgba(0,212,255,.16);overflow:hidden}
    .xfinance>small{color:#7de8ff;font-size:11px;font-weight:900;letter-spacing:.9px}
    .xfinance h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px}
    .xfinance p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 18px}

    .xbank-tabs{display:grid;gap:10px;margin-bottom:16px}
    .xbank{height:64px;border-radius:24px;border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.07);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 16px}
    .xbank strong{font-size:24px}
    .xbank span{font-size:12px;font-weight:900;opacity:.72}
    .xbank.active[data-bank=tbc]{background:linear-gradient(135deg,#003b82,#00a3e0)}
    .xbank.active[data-bank=bog]{background:linear-gradient(135deg,#b63a00,#ff671f)}
    .xbank.active[data-bank=credo]{background:linear-gradient(135deg,#4b0b75,#8e24aa)}

    .xloan-box{border-radius:30px;padding:14px;border:1px solid rgba(255,255,255,.1)}
    .xloan-box.tbc{background:radial-gradient(circle at 85% 8%,rgba(0,163,224,.30),transparent 35%),linear-gradient(135deg,#061827,#061019)}
    .xloan-box.bog{background:radial-gradient(circle at 85% 8%,rgba(255,103,31,.32),transparent 35%),linear-gradient(135deg,#241006,#090807)}
    .xloan-box.credo{background:radial-gradient(circle at 85% 8%,rgba(142,36,170,.34),transparent 35%),linear-gradient(135deg,#1c0828,#09070d)}
    .xloan-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
    .xloan-fields label{padding:13px;border-radius:23px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09)}
    .xloan-fields span{display:block;margin-bottom:8px;color:rgba(255,255,255,.6);font-size:11px;font-weight:900}
    .xloan-fields input,.xloan-fields select{width:100%;height:44px;border-radius:16px;border:1px solid rgba(255,255,255,.13);background:rgba(0,0,0,.3);color:#fff;font-size:15px;font-weight:900;text-align:center}

    .xloan-result{min-height:178px;border-radius:28px;background:rgba(0,0,0,.24);border:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}
    .xloan-result span{color:rgba(255,255,255,.58);font-size:12px;font-weight:900;margin-bottom:8px}
    .xloan-result b{font-size:72px;line-height:1;letter-spacing:-3px;color:#fff}
    .xloan-result small{margin-top:10px;color:rgba(255,255,255,.66);font-size:14px;font-weight:900}

    .xapp-nav{position:fixed;left:12px;right:12px;bottom:8px;height:76px;z-index:99999;border-radius:30px;background:rgba(4,12,18,.88);border:1px solid rgba(0,212,255,.16);backdrop-filter:blur(28px);display:flex;align-items:center;justify-content:space-around}
    .xapp-nav a{color:#85858f;font-size:19px;font-weight:900;text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:5px;min-width:68px}
    .xapp-nav a span{font-size:10px}
    .xapp-nav a.active{color:#fff}

    .md-goal-box{margin-top:13px;border-radius:22px;padding:14px;background:rgba(34,197,94,.10);border:1px solid rgba(34,197,94,.16)}
    .md-goal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
    .md-goal-head span{font-size:12px;color:rgba(255,255,255,.62);font-weight:900}
    .md-goal-head b{font-size:13px;color:#fff;font-weight:950}
    .md-goal-head em{font-style:normal;color:#86efac}
    .md-goal-track{height:11px;border-radius:999px;background:rgba(255,255,255,.10);overflow:hidden}
    .md-goal-track i{display:block;width:0%;height:100%;border-radius:999px;background:linear-gradient(135deg,#22c55e,#7de8ff);transition:.35s ease}
    .md-goal-box small{display:block;margin-top:9px;color:rgba(255,255,255,.64);font-size:12px;font-weight:800}

    .md-goal-edit{display:grid;grid-template-columns:auto 1fr;align-items:center;gap:10px;margin-top:12px;padding:10px 12px;border-radius:18px;background:rgba(0,0,0,.20);border:1px solid rgba(255,255,255,.08)}
    .md-goal-edit span{font-size:11px;color:rgba(255,255,255,.58);font-weight:900}
    .md-goal-edit input{width:100%;height:38px;border-radius:14px;border:1px solid rgba(255,255,255,.12);background:rgba(0,0,0,.28);color:#fff;font-size:18px;font-weight:950;text-align:center}

    
    .md-app-v2{margin:26px 0 0;border-radius:38px;padding:22px;background:linear-gradient(145deg,rgba(255,255,255,.08),rgba(0,212,255,.045));border:1px solid rgba(255,255,255,.12)}
    .mdv2-head span{color:#86efac;font-size:11px;font-weight:900;letter-spacing:.9px}
    .mdv2-head h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px;color:#fff}
    .mdv2-head p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 16px}
    .mdv2-grid{display:grid;gap:13px}
    .mdv2-card{border-radius:30px;padding:16px;background:radial-gradient(circle at top right,rgba(0,212,255,.18),transparent 35%),linear-gradient(135deg,#071018,#05070b);border:1px solid rgba(255,255,255,.09);box-shadow:0 22px 65px rgba(0,0,0,.28)}
    .mdv2-card small{color:#7de8ff;font-size:11px;font-weight:950;letter-spacing:.7px}
    .mdv2-card h3{font-size:24px;line-height:1.05;margin:9px 0 8px;color:#fff;letter-spacing:-.8px}
    .mdv2-card p{margin:0;color:rgba(255,255,255,.64);font-size:13px;line-height:1.5;font-weight:800}
    .mdv2-match a{display:flex;margin-top:13px;height:46px;border-radius:999px;background:#fff;color:#061018;text-decoration:none;align-items:center;justify-content:center;font-size:13px;font-weight:950}
    .mdv2-challengebar,.mdv2-weightbar{height:12px;border-radius:999px;background:rgba(255,255,255,.10);overflow:hidden;margin:13px 0 10px}
    .mdv2-challengebar i,.mdv2-weightbar i{display:block;width:0%;height:100%;border-radius:999px;background:linear-gradient(135deg,#22c55e,#7de8ff);transition:.35s ease}
    .mdv2-weight-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:12px}
    .mdv2-weight-fields label{padding:12px;border-radius:22px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09)}
    .mdv2-weight-fields span{display:block;margin-bottom:8px;color:rgba(255,255,255,.6);font-size:11px;font-weight:900}
    .mdv2-weight-fields input{width:100%;height:44px;border-radius:16px;border:1px solid rgba(255,255,255,.13);background:rgba(0,0,0,.3);color:#fff;font-size:19px;font-weight:900;text-align:center}
    .mdv2-days{height:125px;display:grid;grid-template-columns:repeat(7,1fr);gap:7px;align-items:end;margin:12px 0 14px}
    .mdv2-days b{height:var(--h);min-height:24px;border-radius:999px;background:linear-gradient(180deg,#7de8ff,#0066ff);position:relative;display:flex;align-items:flex-end;justify-content:center}
    .mdv2-days em{position:absolute;bottom:-20px;font-style:normal;color:rgba(255,255,255,.55);font-size:10px;font-weight:900}

    .md-deficit-planner{margin:26px 0 0;border-radius:38px;padding:22px;background:linear-gradient(145deg,rgba(125,232,255,.10),rgba(255,255,255,.035));border:1px solid rgba(125,232,255,.16)}
    .mdp-head span{color:#7de8ff;font-size:11px;font-weight:900;letter-spacing:.9px}
    .mdp-head h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px;color:#fff}
    .mdp-head p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 16px}
    .mdp-card{border-radius:30px;padding:15px;background:radial-gradient(circle at top,rgba(0,212,255,.18),transparent 38%),linear-gradient(135deg,#061018,#05070b);border:1px solid rgba(255,255,255,.09)}
    .mdp-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .mdp-fields label{padding:12px;border-radius:22px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09)}
    .mdp-fields span{display:block;margin-bottom:8px;color:rgba(255,255,255,.6);font-size:11px;font-weight:900}
    .mdp-fields input{width:100%;height:46px;border-radius:16px;border:1px solid rgba(255,255,255,.13);background:rgba(0,0,0,.3);color:#fff;font-size:19px;font-weight:900;text-align:center}
    #mdpCalc{width:100%;height:54px;border:0;border-radius:20px;margin-top:13px;background:linear-gradient(135deg,#e9fbff,#7de8ff);color:#031018;font-size:14px;font-weight:950}
    .mdp-result{margin-top:13px;padding:14px;border-radius:22px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09);color:#dffbff;font-size:13px;line-height:1.55;font-weight:800}


    .xpremium-cats{margin:26px 0 0}
    .xcat-head small{color:#7de8ff;font-size:11px;font-weight:900;letter-spacing:.9px}
    .xcat-head h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px;color:#fff}
    .xcat-head p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 16px}
    .xcat-grid{display:grid;gap:13px}
    .xcat-card{min-height:170px;border-radius:34px;padding:19px;text-decoration:none;color:#fff;display:flex;flex-direction:column;justify-content:flex-end;border:1px solid rgba(255,255,255,.10);box-shadow:0 24px 70px rgba(0,0,0,.35);overflow:hidden;position:relative}
    .xcat-card:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.10),rgba(0,0,0,.86));z-index:0}
    .xcat-card>*{position:relative;z-index:1}
    .xcat-card span{width:max-content;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.12);font-size:11px;font-weight:950;margin-bottom:10px}
    .xcat-card h3{font-size:30px;margin:0 0 5px;letter-spacing:-1px}
    .xcat-card p{margin:0 0 12px;color:rgba(255,255,255,.68);font-size:13px}
    .xcat-card b{width:max-content;padding:10px 14px;border-radius:999px;background:#fff;color:#061018;font-size:12px;font-weight:950}
    .xcat-massage{background:linear-gradient(135deg,rgba(142,36,170,.30),rgba(0,0,0,.10)),var(--cat-img) center/cover}
    .xcat-game{background:linear-gradient(135deg,rgba(0,212,255,.24),rgba(0,0,0,.10)),var(--cat-img) center/cover}
    .xcat-sport{background:linear-gradient(135deg,rgba(245,158,11,.25),rgba(0,0,0,.10)),var(--cat-img) center/cover}


    .md-workout-tracker{margin:26px 0 0;border-radius:38px;padding:22px;background:linear-gradient(145deg,rgba(34,197,94,.12),rgba(0,212,255,.055));border:1px solid rgba(34,197,94,.20);box-shadow:0 28px 80px rgba(0,0,0,.35)}
    .mdw-top span{color:#86efac;font-size:11px;font-weight:900;letter-spacing:.9px}
    .mdw-top h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px;color:#fff}
    .mdw-top p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 18px}
    .mdw-display{border-radius:30px;padding:16px;background:radial-gradient(circle at top,rgba(34,197,94,.22),transparent 36%),linear-gradient(135deg,#06140d,#05070b);border:1px solid rgba(255,255,255,.09)}
    .mdw-time{text-align:center;font-size:58px;line-height:1;font-weight:950;letter-spacing:-2px;margin:10px 0 18px;color:#fff;text-shadow:0 0 28px rgba(34,197,94,.35)}
    .mdw-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:9px}
    .mdw-stats div{min-height:82px;border-radius:22px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}
    .mdw-stats b{font-size:25px;line-height:1;font-weight:950;color:#fff}
    .mdw-stats small{margin-top:7px;color:rgba(255,255,255,.58);font-size:11px;font-weight:900}
    .mdw-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:13px}
    .mdw-fields label{padding:13px;border-radius:23px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09)}
    .mdw-fields span{display:block;margin-bottom:8px;color:rgba(255,255,255,.6);font-size:11px;font-weight:900}
    .mdw-fields input{width:100%;height:48px;border-radius:16px;border:1px solid rgba(255,255,255,.13);background:rgba(0,0,0,.3);color:#fff;font-size:20px;font-weight:900;text-align:center}
    .mdw-buttons{display:grid;grid-template-columns:1fr 1fr 1fr;gap:9px;margin-top:13px}
    .mdw-buttons button{height:50px;border:0;border-radius:18px;color:#fff;font-size:13px;font-weight:950}
    #mdwStart{background:linear-gradient(135deg,#16a34a,#22c55e)}
    #mdwPause{background:linear-gradient(135deg,#f59e0b,#f97316)}
    #mdwReset{background:linear-gradient(135deg,#ef4444,#b91c1c)}
    .mdw-note{margin-top:13px;border-radius:22px;padding:13px;background:rgba(0,212,255,.10);border:1px solid rgba(0,212,255,.12);color:#dffbff;font-size:13px;line-height:1.45;text-align:center;font-weight:800}

}

@media(max-width:768px){

    .xloan-fields select{
        height:52px !important;
        line-height:52px !important;
        padding:0 18px !important;
        font-size:22px !important;
        font-weight:900 !important;
        display:block !important;
        appearance:auto !important;
        text-align:center !important;
    }

    .xloan-fields input{
        height:52px !important;
        line-height:52px !important;
        font-size:22px !important;
        font-weight:900 !important;
    }

    .xloan-fields label{
        display:flex !important;
        flex-direction:column !important;
        justify-content:flex-start !important;
    }

    .xloan-fields label span{
        margin-bottom:10px !important;
    }
}

</style>

<style>
@media(max-width:768px){
    .xapp-nav a{
        gap:7px !important;
    }

    .xapp-nav a svg{
        width:25px !important;
        height:25px !important;
        fill:none !important;
        stroke:currentColor !important;
        stroke-width:1.9 !important;
        stroke-linecap:round !important;
        stroke-linejoin:round !important;
        opacity:.95 !important;
        filter:drop-shadow(0 8px 18px rgba(0,212,255,.12));
    }

    .xapp-nav a.active svg{
        color:#fff !important;
        filter:drop-shadow(0 0 14px rgba(0,212,255,.45));
    }

    .xapp-nav a:nth-child(2) svg,
    .xapp-nav a:nth-child(3) svg,
    .xapp-nav a:nth-child(4) svg{
        color:rgba(255,255,255,.58) !important;
    }

    .xapp-nav a:hover svg,
    .xapp-nav a:active svg{
        color:#fff !important;
        filter:drop-shadow(0 0 14px rgba(0,212,255,.35));
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const mobileContact = document.getElementById("openMobileContactModal");
    const modal = document.getElementById("mdContactModal");

    if(mobileContact && modal){
        mobileContact.addEventListener("click", function(e){
            e.preventDefault();
            modal.classList.add("active");
            document.body.style.overflow = "hidden";
        });
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded',function(){
    const banks=[...document.querySelectorAll('.xbank')],price=document.getElementById('xLoanPrice'),months=document.getElementById('xLoanMonths'),monthly=document.getElementById('xLoanMonthly'),bankName=document.getElementById('xLoanBank'),box=document.getElementById('xLoanBox');
    let rate=1.18,name='TBC',key='tbc';
    function calc(){if(!price||!months||!monthly)return;monthly.textContent=Math.ceil((Number(price.value||0)*rate)/Number(months.value||1))+'₾';bankName.textContent=name+' {{ __('messages.installment_word') }}';box.className='xloan-box '+key}
    banks.forEach(b=>b.onclick=()=>{banks.forEach(x=>x.classList.remove('active'));b.classList.add('active');rate=Number(b.dataset.rate);key=b.dataset.bank;name=b.querySelector('strong').textContent;calc()});
    price&&price.addEventListener('input',calc);months&&months.addEventListener('change',calc);calc();
});

document.addEventListener('DOMContentLoaded',function(){
    const timeEl=document.getElementById('mdwTime');
    if(!timeEl)return;

    const calEl=document.getElementById('mdwCalories');
    const distEl=document.getElementById('mdwDistance');
    const speedView=document.getElementById('mdwSpeedView');
    const weight=document.getElementById('mdwWeight');
    const speed=document.getElementById('mdwSpeed');
    const note=document.getElementById('mdwNote');
    const start=document.getElementById('mdwStart');
    const pause=document.getElementById('mdwPause');
    const reset=document.getElementById('mdwReset');

    let sec=0;
    let timer=null;
    let running=false;

    function pad(n){return String(n).padStart(2,'0')}
    function render(){
        const w=Number(weight.value)||90;
        const s=Number(speed.value)||4.5;
        const h=sec/3600;
        const km=s*h;
        const met=s<=4?3.5:(s<=6?5.5:7.5);
        const kcal=Math.round(met*w*h);

        timeEl.textContent=pad(Math.floor(sec/60))+':'+pad(sec%60);
        calEl.textContent=kcal;
        distEl.textContent=km.toFixed(2);
        speedView.textContent=s.toFixed(1);

        if(goalNow&&goalBar&&goalText){
            const goal=Number(goalInput&&goalInput.value)||300;
            const percent=Math.min(100,Math.round((kcal/goal)*100));
            goalNow.textContent=kcal;
            goalBar.style.width=percent+'%';
            if(goalTargetView)goalTargetView.textContent=goal;
            goalText.textContent=percent>=100?'{{ __('messages.mobile_tracker_goal_done') }}':'{{ __('messages.dfc_goal_progress_prefix') }} '+percent+'% {{ __('messages.dfc_goal_progress_suffix') }}';
        }

        if(sec>0){
            note.textContent='{{ __('messages.mobile_tracker_working_prefix') }} '+kcal+' {{ __('messages.dfc_calories') }} {{ __('messages.mobile_tracker_working_mid') }} '+km.toFixed(2)+' {{ __('messages.dfc_km') }} {{ __('messages.mobile_tracker_working_suffix') }}';
        }
    }

    start.addEventListener('click',function(){
        if(running)return;
        running=true;
        note.textContent='ვარჯიში დაიწყო — დრო ლაივში მიდის.';
        timer=setInterval(function(){
            sec++;
            render();
        },1000);
    });

    pause.addEventListener('click',function(){
        running=false;
        clearInterval(timer);
        note.textContent='დაპაუზებულია — Start-ზე დაჭერით გააგრძელებ.';
    });

    reset.addEventListener('click',function(){
        running=false;
        clearInterval(timer);
        sec=0;
        timeEl.textContent='00:00';
        calEl.textContent='0';
        distEl.textContent='0.00';
        speedView.textContent=(Number(speed.value)||4.5).toFixed(1);
        note.textContent='მზადაა — დააჭირე Start-ს.';
        if(goalNow&&goalBar&&goalText){
            goalNow.textContent='0';
            goalBar.style.width='0%';
            goalText.textContent='{{ __('messages.mobile_tracker_goal_start') }}';
            if(goalTargetView&&goalInput)goalTargetView.textContent=goalInput.value||300;
        }
    });

    weight.addEventListener('input',render);
    speed.addEventListener('input',render);
    render();
});


/* SMART BODY PLAN JS */

document.addEventListener('DOMContentLoaded',function(){
    const btn=document.getElementById('mdpCalc');
    if(!btn)return;

    btn.addEventListener('click',function(){
        const w=Number(document.getElementById('mdpWeight').value)||100;
        const h=Number(document.getElementById('mdpHeight').value)||170;
        const age=Number(document.getElementById('mdpAge').value)||28;
        const goal=Number(document.getElementById('mdpGoal').value)||3;
        const result=document.getElementById('mdpResult');

        const safeGoal=Math.min(goal,4);
        const dailyDeficit=Math.round((safeGoal*7700)/30);
        const bmr=Math.round(10*w+6.25*h-5*age+5);
        const maintenance=Math.round(bmr*1.35);
        const targetCalories=Math.max(1400,maintenance-dailyDeficit);

        const walkKcalPerMin=Math.max(4.5, Math.round((w*0.075)*10)/10);
        const treadmillMinutes=Math.round((dailyDeficit*0.45)/walkKcalPerMin);

        const warning=goal>4
            ? '<br><br><b style="color:#fde68a">{{ __('messages.mobile_deficit_warning') }}</b>'
            : '';

        result.innerHTML =
            '{{ __('messages.mobile_deficit_result_maintenance') }} <b>'+maintenance+' {{ __('messages.dfc_calories') }}</b><br>'+
            '{{ __('messages.mobile_deficit_result_deficit') }} <b>'+dailyDeficit+' {{ __('messages.dfc_calories') }}</b><br>'+
            '{{ __('messages.mobile_deficit_result_target') }} <b>'+targetCalories+' {{ __('messages.mobile_calories_day') }}</b><br>'+
            'ბილიკზე სიარული: <b>'+treadmillMinutes+' წუთი</b> დღეში საშუალო ტემპით.'+
            warning;
    });
});


/* MDHOME APP V2 */

document.addEventListener('DOMContentLoaded',function(){
    const summaryTitle=document.getElementById('mdv2SummaryTitle');
    if(!summaryTitle)return;

    const summaryText=document.getElementById('mdv2SummaryText');
    const product=document.getElementById('mdv2Product');
    const productText=document.getElementById('mdv2ProductText');
    const productLink=document.getElementById('mdv2ProductLink');
    const challengeBar=document.getElementById('mdv2ChallengeBar');
    const challengeText=document.getElementById('mdv2ChallengeText');
    const nowWeight=document.getElementById('mdv2NowWeight');
    const goalWeight=document.getElementById('mdv2GoalWeight');
    const weightBar=document.getElementById('mdv2WeightBar');
    const weightText=document.getElementById('mdv2WeightText');

    function getNum(id, fallback){
        const el=document.getElementById(id);
        return el ? (Number(el.textContent || el.value) || fallback) : fallback;
    }

    function updateWeightGoal(){
        const now=Number(nowWeight.value)||100;
        const goal=Number(goalWeight.value)||95;
        const left=Math.max(0, now-goal);
        const percent=Math.max(0, Math.min(100, Math.round(((now-left)/now)*100)));
        weightBar.style.width=percent+'%';
        weightText.textContent=left<=0?'{{ __('messages.mobile_assistant_weight_done') }}':'{{ __('messages.mobile_assistant_weight_left_prefix') }} '+left.toFixed(1)+' {{ __('messages.dfc_km') }}.';
    }

    function updateSmartCards(){
        const secondsText=document.getElementById('mdwTime')?.textContent || '00:00';
        const kcal=getNum('mdwCalories',0);
        const km=getNum('mdwDistance',0);
        const speed=getNum('mdwSpeedView',4.5);

        summaryTitle.textContent=kcal>0?'{{ __('messages.mobile_assistant_summary_ready') }}':'{{ __('messages.mobile_assistant_summary_empty_title') }}';
        summaryText.textContent=kcal>0
            ? '{{ __('messages.mobile_assistant_summary_prefix') }} '+secondsText+' {{ __('messages.mobile_assistant_minutes') }}, {{ __('messages.mobile_tracker_working_prefix') }} '+kcal+' {{ __('messages.dfc_calories') }} {{ __('messages.mobile_tracker_working_mid') }} '+km.toFixed(2)+' {{ __('messages.dfc_km') }} {{ __('messages.mobile_tracker_working_suffix') }}'
            : '{{ __('messages.mobile_assistant_summary_empty_text') }}';

        const challengePercent=Math.min(100, Math.round((kcal/160)*100));
        challengeBar.style.width=challengePercent+'%';
        challengeText.textContent=challengePercent>=100
            ? '{{ __('messages.mobile_assistant_challenge_done') }}'
            : '{{ __('messages.mobile_assistant_challenge_prefix') }} '+challengePercent+'% {{ __('messages.dfc_goal_progress_suffix') }}';

        if(speed>=6 || kcal>=180){
            product.textContent='X6 Pro';
            productText.textContent='{{ __('messages.mobile_assistant_product_x6') }}';
            productLink.href='/product/x6-pro';
        }else if(speed>=4.5 || kcal>=80){
            product.textContent='X3 Home';
            productText.textContent='{{ __('messages.mobile_assistant_product_x3') }}';
            productLink.href='/product/x3-home';
        }else{
            product.textContent='M1 Compact';
            productText.textContent='{{ __('messages.mobile_assistant_product_m1') }}';
            productLink.href='/product/m1';
        }
    }

    nowWeight.addEventListener('input',updateWeightGoal);
    goalWeight.addEventListener('input',updateWeightGoal);

    setInterval(updateSmartCards,1000);
    updateWeightGoal();
    updateSmartCards();
});

</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const stories = [...document.querySelectorAll('.xstory')];
    if (!stories.length) return;

    let activeIndex = 0;
    let timer = null;

    let modal = document.getElementById('xStoryModal');

    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'xStoryModal';
        document.body.appendChild(modal);
    }

    modal.innerHTML = `
        <div class="xstory-modal-bg"></div>
        <div class="xstory-modal-card">
            <div class="xstory-progress" id="xStoryProgress"></div>

            <button class="xstory-modal-close" type="button">×</button>
            <button class="xstory-arrow xstory-prev" type="button">‹</button>
            <button class="xstory-arrow xstory-next" type="button">›</button>

            <img id="xStoryModalImg" src="" alt="">

            <div class="xstory-modal-content">
                <h3 id="xStoryModalTitle"></h3>
                <p id="xStoryModalPrice"></p>
                <a id="xStoryModalLink" href="#">პროდუქტის ნახვა</a>
            </div>
        </div>
    `;

    const img = document.getElementById('xStoryModalImg');
    const title = document.getElementById('xStoryModalTitle');
    const price = document.getElementById('xStoryModalPrice');
    const link = document.getElementById('xStoryModalLink');
    const progress = document.getElementById('xStoryProgress');

    function renderProgress() {
        progress.innerHTML = stories.map((_, i) => {
            return `<span class="${i === activeIndex ? 'active' : ''}"></span>`;
        }).join('');
    }

    function showStory(index) {
        activeIndex = (index + stories.length) % stories.length;
        const story = stories[activeIndex];

        img.src = story.dataset.img || '';
        title.textContent = story.dataset.title || '';
        price.textContent = story.dataset.price || '';
        link.href = story.dataset.link || '#';

        renderProgress();
        restartAuto();
    }

    function openStory(index) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        showStory(index);
    }

    function closeStory() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        clearInterval(timer);
        timer = null;
    }

    function nextStory() {
        showStory(activeIndex + 1);
    }

    function prevStory() {
        showStory(activeIndex - 1);
    }

    function restartAuto() {
        clearInterval(timer);
        timer = setInterval(nextStory, 3000);
    }

    stories.forEach(function (story, index) {
        story.style.cursor = 'pointer';
        story.addEventListener('click', function () {
            openStory(index);
        });
    });

    modal.querySelector('.xstory-modal-close').addEventListener('click', closeStory);
    modal.querySelector('.xstory-modal-bg').addEventListener('click', closeStory);
    modal.querySelector('.xstory-next').addEventListener('click', nextStory);
    modal.querySelector('.xstory-prev').addEventListener('click', prevStory);

    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('active')) return;
        if (e.key === 'Escape') closeStory();
        if (e.key === 'ArrowRight') nextStory();
        if (e.key === 'ArrowLeft') prevStory();
    });
});
</script>

<style>
#xStoryModal{
    position:fixed;
    inset:0;
    z-index:999999;
    display:none;
    align-items:stretch;
    justify-content:stretch;
    padding:0;
}
#xStoryModal.active{display:flex}
.xstory-modal-bg{
    position:absolute;
    inset:0;
    background:#000;
}
.xstory-modal-card{
    position:relative;
    width:100vw;
    height:100vh;
    overflow:hidden;
    border-radius:0;
    background:#000;
    border:0;
    box-shadow:none;
}
.xstory-progress{
    position:absolute;
    top:14px;
    left:16px;
    right:62px;
    z-index:4;
    display:flex;
    gap:6px;
}
.xstory-progress span{
    flex:1;
    height:4px;
    border-radius:20px;
    background:rgba(255,255,255,.28);
}
.xstory-progress span.active{background:#fff}
.xstory-modal-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.xstory-modal-card:after{
    content:"";
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    height:62%;
    background:linear-gradient(to top,rgba(0,0,0,.96),rgba(0,0,0,.45),transparent);
    pointer-events:none;
}
</style>


<style>
#xStoryModal .xstory-modal-close{
    position:absolute !important;
    top:18px !important;
    right:16px !important;
    z-index:20 !important;
    width:42px !important;
    height:42px !important;
    border:0 !important;
    border-radius:50% !important;
    background:rgba(0,0,0,.55) !important;
    color:#fff !important;
    font-size:30px !important;
    line-height:38px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
}

#xStoryModal .xstory-arrow{
    position:absolute !important;
    top:50% !important;
    transform:translateY(-50%) !important;
    z-index:20 !important;
    width:44px !important;
    height:58px !important;
    border:0 !important;
    border-radius:18px !important;
    background:rgba(0,0,0,.42) !important;
    color:#fff !important;
    font-size:44px !important;
    line-height:44px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
}

#xStoryModal .xstory-prev{
    left:12px !important;
}

#xStoryModal .xstory-next{
    right:12px !important;
}
</style>

<style>
#xStoryModal .xstory-modal-content{
    position:absolute !important;
    z-index:25 !important;
    left:20px !important;
    right:20px !important;
    bottom:28px !important;
    color:#fff !important;
}

#xStoryModal .xstory-modal-content h3{
    margin:0 0 8px !important;
    font-size:28px !important;
    font-weight:1000 !important;
}

#xStoryModal .xstory-modal-content p{
    margin:0 0 16px !important;
    color:#76e4ff !important;
    font-weight:900 !important;
}

#xStoryModal .xstory-modal-content a{
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    width:100% !important;
    height:52px !important;
    border-radius:18px !important;
    background:linear-gradient(135deg,#00d4ff,#0066ff) !important;
    color:#fff !important;
    text-decoration:none !important;
    font-weight:1000 !important;
    box-shadow:0 16px 40px rgba(0,102,255,.35) !important;
}
</style>

<style>
#xStoryModal .xstory-progress span{
    position:relative !important;
    overflow:hidden !important;
    background:rgba(255,255,255,.28) !important;
}

#xStoryModal .xstory-progress span.active{
    background:rgba(255,255,255,.28) !important;
}

#xStoryModal .xstory-progress span.active::after{
    content:"";
    position:absolute;
    left:0;
    top:0;
    bottom:0;
    width:100%;
    background:#fff;
    transform-origin:left;
    animation:xStoryFill 3s linear forwards;
}

@keyframes xStoryFill{
    from{transform:scaleX(0)}
    to{transform:scaleX(1)}
}
</style>


<style>
@media(max-width:900px){
    .xmobile-journal{
        margin:28px 0 12px;
        padding:20px;
        border-radius:30px;
        background:
            radial-gradient(circle at top left,rgba(0,212,255,.22),transparent 42%),
            linear-gradient(145deg,rgba(255,255,255,.08),rgba(255,255,255,.035));
        border:1px solid rgba(255,255,255,.1);
        box-shadow:0 22px 70px rgba(0,0,0,.28);
    }
    .xmobile-journal-head span{
        display:inline-flex;
        padding:7px 11px;
        border-radius:999px;
        background:rgba(0,212,255,.12);
        border:1px solid rgba(0,212,255,.25);
        color:#73eaff;
        font-size:10px;
        font-weight:1000;
        letter-spacing:.08em;
    }
    .xmobile-journal-head h2{
        margin:13px 0 6px;
        font-size:24px;
        line-height:1.05;
        font-weight:1000;
        color:#fff;
    }
    .xmobile-journal-head p{
        margin:0 0 16px;
        color:rgba(255,255,255,.62);
        font-size:13px;
        font-weight:800;
    }
    .xmobile-journal-list{
        display:flex;
        flex-direction:column;
        gap:12px;
    }
    .xmobile-journal-card{
        display:grid;
        grid-template-columns:96px 1fr;
        gap:13px;
        padding:10px;
        border-radius:24px;
        background:rgba(0,0,0,.24);
        border:1px solid rgba(255,255,255,.08);
        box-shadow:inset 0 1px 0 rgba(255,255,255,.06);
    }
    .xmobile-journal-img{
        width:96px;
        height:96px;
        border-radius:20px;
        background-size:cover;
        background-position:center;
        box-shadow:0 12px 30px rgba(0,0,0,.35);
    }
    .xmobile-journal-card span{
        display:inline-flex;
        margin:4px 0 7px;
        color:#78eaff;
        font-size:11px;
        font-weight:1000;
    }
    .xmobile-journal-card h3{
        margin:0 0 6px;
        color:#fff;
        font-size:15px;
        line-height:1.18;
        font-weight:1000;
    }
    .xmobile-journal-card p{
        margin:0;
        color:rgba(255,255,255,.58);
        font-size:12px;
        line-height:1.35;
        font-weight:700;
    }
}
@media(min-width:901px){
    .xmobile-journal{display:none!important}
}
</style>


<style>
@media(max-width:900px){
    .xmobile-lang-switcher{
        display:flex;
        align-items:center;
        justify-content:flex-end;
        gap:6px;
        margin:0 0 12px;
    }
    .xmobile-lang-switcher a{
        width:38px;
        height:32px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:999px;
        background:rgba(255,255,255,.07);
        border:1px solid rgba(255,255,255,.1);
        color:rgba(255,255,255,.62);
        text-decoration:none;
        font-size:12px;
        font-weight:1000;
    }
    .xmobile-lang-switcher a.active{
        color:#fff;
        background:linear-gradient(135deg,#00d4ff,#0066ff);
        box-shadow:0 10px 25px rgba(0,102,255,.28);
    }
}
@media(min-width:901px){
    .xmobile-lang-switcher{display:none!important}
}
</style>

@include('partials.auto-translate')
