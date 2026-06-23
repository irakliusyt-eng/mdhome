<?php


use App\Http\Controllers\Admin\MdAdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AuthController;

Route::prefix('mdadmin')->name('mdadmin.')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'attempt'])->name('login.attempt');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('mdadmin.auth')->group(function () {
        Route::get('/', [MdAdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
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
    return view('home');
});


Route::get('/product/{slug}', function ($slug) {
    $products = [
        'x6-pro' => [
            'name' => 'MDSHOP X6 Pro',
            'price' => '2,999₾',
            'month' => '79₾',
            'month_bog' => '82₾',
            'month_credo' => '76₾',
            'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80',
            'description' => 'პრემიუმ სარბენი ბილიკი სახლისთვის. ძლიერი ძრავი, კომფორტული სირბილის ზედაპირი და თანამედროვე დიზაინი ყოველდღიური ვარჯიშისთვის.',
            'specs' => [
                'სიჩქარე' => '0–14 კმ/სთ',
                'დასაკეცი სისტემა' => 'კი',
                'ეკრანი' => 'LCD Display',
                'გამოყენება' => 'სახლი / ოფისი',
            ],
        ],
        'x3-home' => [
            'name' => 'MDSHOP X3 Home',
            'price' => '2,249₾',
            'month' => '69₾',
            'month_bog' => '72₾',
            'month_credo' => '66₾',
            'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
            'description' => 'კომპაქტური სარბენი ბილიკი ყოველდღიური ვარჯიშისთვის. იდეალურია სახლში სივრცის ეკონომიისთვის.',
            'specs' => [
                'სიჩქარე' => '0–12 კმ/სთ',
                'დასაკეცი სისტემა' => 'კი',
                'ეკრანი' => 'LED Display',
                'გამოყენება' => 'სახლი',
            ],
        ],
        'm1' => [
            'name' => 'MDSHOP M1',
            'price' => '1,699₾',
            'month' => '59₾',
            'month_bog' => '62₾',
            'month_credo' => '57₾',
            'image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=80',
            'description' => 'ბიუჯეტური და პრაქტიკული მოდელი მსუბუქი ვარჯიშისთვის. მარტივი სამართავი და კომფორტული ყოველდღიური გამოყენებისთვის.',
            'specs' => [
                'სიჩქარე' => '0–10 კმ/სთ',
                'დასაკეცი სისტემა' => 'კი',
                'ეკრანი' => 'Basic Display',
                'გამოყენება' => 'მსუბუქი ვარჯიში',
            ],
        ],
        'x8-elite' => [
            'name' => 'MDSHOP X8 Elite',
            'price' => '3,499₾',
            'month' => '89₾',
            'month_bog' => '92₾',
            'month_credo' => '86₾',
            'image' => 'https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Elite კლასის სარბენი ბილიკი უფრო ინტენსიური ვარჯიშისთვის. პრემიუმ კონსტრუქცია და ძლიერი ფუნქციონალი.',
            'specs' => [
                'სიჩქარე' => '0–16 კმ/სთ',
                'დასაკეცი სისტემა' => 'კი',
                'ეკრანი' => 'Premium Display',
                'გამოყენება' => 'ინტენსიური ვარჯიში',
            ],
        ],
    ];

    abort_unless(isset($products[$slug]), 404);

    return view('products.show', [
        'product' => $products[$slug],
    ]);
});
