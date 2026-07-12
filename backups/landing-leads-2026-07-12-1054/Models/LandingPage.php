<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'slug',
        'template',
        'kicker',
        'subtitle',
        'hero_image',
        'badge_1',
        'badge_2',
        'badge_3',
        'cta_text',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
