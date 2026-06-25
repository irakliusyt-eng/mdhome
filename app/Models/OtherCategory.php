<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherCategory extends Model
{
    protected $fillable = [
        'key',
        'title',
        'product_id',
        'mobile_product_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function mobileProduct()
    {
        return $this->belongsTo(Product::class, 'mobile_product_id');
    }
}
