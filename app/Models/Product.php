<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'name_en',
        'name_ru',
        'slug',
        'category_key',
        'price',
        'old_price',
        'monthly_price',
        'tbc_monthly',
        'bog_monthly',
        'credo_monthly',
        'image',
        'gallery',
        'short_description',
        'description',
        'specs',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'specs' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getLocalizedNameAttribute(): ?string
    {
        $locale = app()->getLocale();

        if ($locale === 'ka') {
            return $this->name;
        }

        $translated = $this->{"name_{$locale}"} ?? null;

        return $translated !== null && $translated !== '' ? $translated : $this->name;
    }
}
