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
        'lead_form_enabled',
        'lead_form_title',
        'lead_form_button_text',
        'lead_form_success_text',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lead_form_enabled' => 'boolean',
    ];

    public const DEFAULT_LEAD_FORM_TITLE = 'დატოვეთ საკონტაქტო ინფორმაცია';
    public const DEFAULT_LEAD_FORM_BUTTON_TEXT = 'დამიკავშირდით';
    public const DEFAULT_LEAD_FORM_SUCCESS_TEXT = 'თქვენი მოთხოვნა მიღებულია. ჩვენი ოპერატორი მალე დაგიკავშირდებათ.';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function leads()
    {
        return $this->hasMany(LandingLead::class);
    }

    public function leadFormTitleText(): string
    {
        return $this->lead_form_title ?: self::DEFAULT_LEAD_FORM_TITLE;
    }

    public function leadFormButtonDisplayText(): string
    {
        return $this->lead_form_button_text ?: self::DEFAULT_LEAD_FORM_BUTTON_TEXT;
    }

    public function leadFormSuccessDisplayText(): string
    {
        return $this->lead_form_success_text ?: self::DEFAULT_LEAD_FORM_SUCCESS_TEXT;
    }
}
