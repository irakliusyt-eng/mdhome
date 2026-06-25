<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobileHeroSlide extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'description',
        'button_text',
        'button_link',
        'image',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
