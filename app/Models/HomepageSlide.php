<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSlide extends Model
{
    protected $fillable = [
        'key',
        'title',
        'image',
        'mobile_image',

        'product_1_id',
        'product_2_id',
        'product_3_id',
        'product_4_id',

        'popular_massage_product_id',
        'popular_tennis_product_id',
        'popular_billiard_product_id',
        'popular_basketball_product_id',

        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product1()
    {
        return $this->belongsTo(Product::class, 'product_1_id');
    }

    public function product2()
    {
        return $this->belongsTo(Product::class, 'product_2_id');
    }

    public function product3()
    {
        return $this->belongsTo(Product::class, 'product_3_id');
    }

    public function product4()
    {
        return $this->belongsTo(Product::class, 'product_4_id');
    }

    public function popularMassageProduct()
    {
        return $this->belongsTo(Product::class, 'popular_massage_product_id');
    }

    public function popularTennisProduct()
    {
        return $this->belongsTo(Product::class, 'popular_tennis_product_id');
    }

    public function popularBilliardProduct()
    {
        return $this->belongsTo(Product::class, 'popular_billiard_product_id');
    }

    public function popularBasketballProduct()
    {
        return $this->belongsTo(Product::class, 'popular_basketball_product_id');
    }
}
