<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LandingLeadController;


use App\Http\Controllers\Admin\MdAdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminStoryController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminLandingController;
use App\Http\Controllers\Admin\AdminLandingLeadController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminHomepageSlideController;
use App\Http\Controllers\Admin\AdminPopularCategoryController;
use App\Http\Controllers\Admin\AdminFeaturedProductController;
use App\Http\Controllers\Admin\AdminOtherCategoryController;
use App\Http\Controllers\Admin\AdminInstallmentSettingsController;

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/landing-leads', [LandingLeadController::class, 'store'])->name('landing-leads.store');

Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/return/{flittOrderId}', [PaymentController::class, 'return'])->name('payment.return');

Route::post('/payment/bog-callback', [PaymentController::class, 'bogCallback'])->name('payment.bog.callback');
Route::get('/payment/bog/success', [PaymentController::class, 'bogSuccess'])->name('payment.bog.success');
Route::get('/payment/bog/fail', [PaymentController::class, 'bogFail'])->name('payment.bog.fail');

Route::prefix('mdadmin')->name('mdadmin.')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'attempt'])->name('login.attempt');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('mdadmin.auth')->group(function () {
        Route::get('/', [MdAdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/other-categories', [AdminOtherCategoryController::class, 'index'])->name('other-categories.index');
        Route::get('/other-categories/{otherCategory}/edit', [AdminOtherCategoryController::class, 'edit'])->name('other-categories.edit');
        Route::put('/other-categories/{otherCategory}', [AdminOtherCategoryController::class, 'update'])->name('other-categories.update');

        Route::get('/featured-products', [AdminFeaturedProductController::class, 'index'])->name('featured-products.index');
        Route::get('/featured-products/{featuredProduct}/edit', [AdminFeaturedProductController::class, 'edit'])->name('featured-products.edit');
        Route::put('/featured-products/{featuredProduct}', [AdminFeaturedProductController::class, 'update'])->name('featured-products.update');

        Route::get('/popular-categories', [AdminPopularCategoryController::class, 'index'])->name('popular-categories.index');
        Route::get('/popular-categories/{popularCategory}/edit', [AdminPopularCategoryController::class, 'edit'])->name('popular-categories.edit');
        Route::put('/popular-categories/{popularCategory}', [AdminPopularCategoryController::class, 'update'])->name('popular-categories.update');

        Route::get('/homepage-slides', [AdminHomepageSlideController::class, 'index'])->name('homepage-slides.index');
        Route::get('/homepage-slides/{slide}/edit', [AdminHomepageSlideController::class, 'edit'])->name('homepage-slides.edit');
        Route::put('/homepage-slides/{slide}', [AdminHomepageSlideController::class, 'update'])->name('homepage-slides.update');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        Route::post('/orders/{order}/check-credo-status', [AdminOrderController::class, 'checkCredoStatus'])->name('orders.check-credo-status');
        Route::post('/orders/{order}/check-tbc-status', [AdminOrderController::class, 'checkTbcStatus'])->name('orders.check-tbc-status');
        Route::post('/orders/{order}/confirm-tbc-installment', [AdminOrderController::class, 'confirmTbcInstallment'])->name('orders.confirm-tbc-installment');
        Route::post('/orders/{order}/cancel-tbc-installment', [AdminOrderController::class, 'cancelTbcInstallment'])->name('orders.cancel-tbc-installment');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::get('/news/{id}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{id}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{id}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

        Route::get('/stories', [AdminStoryController::class, 'index'])->name('stories.index');
        Route::get('/stories/create', [AdminStoryController::class, 'create'])->name('stories.create');
        Route::post('/stories', [AdminStoryController::class, 'store'])->name('stories.store');
        Route::get('/stories/{id}/edit', [AdminStoryController::class, 'edit'])->name('stories.edit');
        Route::put('/stories/{id}', [AdminStoryController::class, 'update'])->name('stories.update');
        Route::delete('/stories/{id}', [AdminStoryController::class, 'destroy'])->name('stories.destroy');


        Route::get('/landings', [AdminLandingController::class, 'index'])->name('landings.index');
        Route::get('/landings/create', [AdminLandingController::class, 'create'])->name('landings.create');
        Route::post('/landings', [AdminLandingController::class, 'store'])->name('landings.store');
        Route::get('/landings/{landing}/edit', [AdminLandingController::class, 'edit'])->name('landings.edit');
        Route::put('/landings/{landing}', [AdminLandingController::class, 'update'])->name('landings.update');
        Route::delete('/landings/{landing}', [AdminLandingController::class, 'destroy'])->name('landings.destroy');

        Route::get('/landing-leads', [AdminLandingLeadController::class, 'index'])->name('landing-leads.index');
        Route::put('/landing-leads/{landingLead}', [AdminLandingLeadController::class, 'update'])->name('landing-leads.update');
        Route::delete('/landing-leads/{landingLead}', [AdminLandingLeadController::class, 'destroy'])->name('landing-leads.destroy');

        Route::get('/installment-settings', [AdminInstallmentSettingsController::class, 'edit'])->name('installment-settings.edit');
        Route::put('/installment-settings', [AdminInstallmentSettingsController::class, 'update'])->name('installment-settings.update');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/create', [AdminReviewController::class, 'create'])->name('reviews.create');
        Route::post('/reviews', [AdminReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{id}/edit', [AdminReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('/reviews/{id}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });
});

Route::get('/lang/{locale}', function ($locale) {
    abort_unless(in_array($locale, ['ka', 'en', 'ru'], true), 404);

    session()->forget('locale');
    session()->put('locale', $locale);
    session()->save();

    return redirect('/');
})->name('lang.switch');


Route::get('/', function () {
    $featuredNews = \App\Models\News::where('is_active', 1)
        ->where('is_featured', 1)
        ->where(function ($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        })
        ->latest('published_at')
        ->latest('id')
        ->first();

    $latestNews = \App\Models\News::where('is_active', 1)
        ->where(function ($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        })
        ->latest('published_at')
        ->latest('id')
        ->take(6)
        ->get();

    return view('home', compact('featuredNews', 'latestNews'));
});

Route::get('/news/{slug}', function ($slug) {
    $news = \App\Models\News::where('slug', $slug)
        ->where('is_active', 1)
        ->where(function ($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        })
        ->firstOrFail();

    $latestNews = \App\Models\News::where('is_active', 1)
        ->where('id', '!=', $news->id)
        ->where(function ($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        })
        ->latest('published_at')
        ->latest('id')
        ->take(3)
        ->get();

    return view('news.show', compact('news', 'latestNews'));
})->name('news.show');


Route::get('/category/massage', function () {
    $products = \App\Models\Product::where('is_active', 1)
        ->where('category_key', 'massage')
        ->latest('id')
        ->get();

    return view('categories.massage', compact('products'));
})->name('category.massage');


Route::get('/landing/{slug}', function ($slug) {
    $landing = \App\Models\LandingPage::with('product')
        ->where('slug', $slug)
        ->where('is_active', 1)
        ->firstOrFail();

    return view('landing.show', compact('landing'));
})->name('landing.show');


Route::get('/products', function (\Illuminate\Http\Request $request) {
    $category = $request->query('category');

    $products = \App\Models\Product::where('is_active', 1)
        ->when($category, function ($q) use ($category) {
            $q->where('category_key', $category);
        })
        ->latest('id')
        ->get();

    return view('products.index', compact('products', 'category'));
})->name('products.index');


Route::get('/product/{slug}', function ($slug) {
    if ($slug === 'pro-billiard-table') {
        $product = \App\Models\Product::where('slug', $slug)->where('is_active', 1)->first();
        return view('products.billiard-table', compact('product'));
    }

    if ($slug === 'pro-tennis-table') {
        $product = \App\Models\Product::where('slug', $slug)->where('is_active', 1)->first();
        return view('products.tennis-table', compact('product'));
    }

    $dbProduct = \App\Models\Product::where('slug', $slug)
        ->where('is_active', 1)
        ->first();

    if ($dbProduct) {
        if ($dbProduct->landing_enabled) {
            return view('products.dynamic-landing', [
                'product' => $dbProduct,
            ]);
        }

        $image = $dbProduct->image;

        if ($image && !str_starts_with($image, 'http')) {
            $image = asset('storage/'.$image);
        }

        if (!$image) {
            $image = 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80';
        }

        $gallery = [];

        if (is_array($dbProduct->gallery)) {
            foreach ($dbProduct->gallery as $item) {
                if (!$item) continue;

                if (str_starts_with($item, 'http')) {
                    $gallery[] = $item;
                } else {
                    $gallery[] = asset('storage/'.$item);
                }
            }
        }

        if (empty($gallery)) {
            $gallery = [$image, $image, $image];
        }

        $product = [
            'db_id' => $dbProduct->id,
            'name' => $dbProduct->name,
            'price' => $dbProduct->price ?: 'ფასი შეთანხმებით',
            'month' => $dbProduct->monthly_price ?: '',
            'month_bog' => $dbProduct->bog_monthly ?: $dbProduct->monthly_price,
            'month_credo' => $dbProduct->credo_monthly ?: $dbProduct->monthly_price,
            'image' => $image,
            'gallery' => $gallery,
            'description' => $dbProduct->description ?: $dbProduct->short_description,
            'specs' => is_array($dbProduct->specs) ? $dbProduct->specs : [],
        ];

        return view('products.show', [
            'product' => $product,
        ]);
    }

    $products = [
        'x6-pro' => [
            'db_id' => null,
            'name' => 'MDHOME X6 Pro',
            'price' => '2,999₾',
            'month' => '79₾',
            'month_bog' => '82₾',
            'month_credo' => '76₾',
            'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=80',
            ],
            'description' => 'პრემიუმ სარბენი ბილიკი სახლისთვის. ძლიერი ძრავი, კომფორტული სირბილის ზედაპირი და თანამედროვე დიზაინი ყოველდღიური ვარჯიშისთვის.',
            'specs' => [
                'სიჩქარე' => '0–14 კმ/სთ',
                'დასაკეცი სისტემა' => 'კი',
                'ეკრანი' => 'LCD Display',
                'გამოყენება' => 'სახლი / ოფისი',
            ],
        ],
    ];

    abort_unless(isset($products[$slug]), 404);

    return view('products.show', [
        'product' => $products[$slug],
    ]);
})->name('product.show');

