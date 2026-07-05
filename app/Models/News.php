<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
        'excerpt',
        'content',
        'title_en',
        'title_ru',
        'excerpt_en',
        'excerpt_ru',
        'content_en',
        'content_ru',
        'is_featured',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function localized(string $field): ?string
    {
        $locale = app()->getLocale();

        if ($locale === 'ka') {
            return $this->{$field};
        }

        $translated = $this->{"{$field}_{$locale}"} ?? null;

        return $translated !== null && $translated !== '' ? $translated : $this->{$field};
    }

    public function getLocalizedTitleAttribute(): ?string
    {
        return $this->localized('title');
    }

    public function getLocalizedExcerptAttribute(): ?string
    {
        return $this->localized('excerpt');
    }

    public function getLocalizedContentAttribute(): ?string
    {
        return $this->localized('content');
    }
}
