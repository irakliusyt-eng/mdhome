<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingLead extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'landing_page_id',
        'name',
        'phone',
        'landing_title',
        'landing_slug',
        'product_title',
        'page_url',
        'status',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_NEW => 'ახალი',
            self::STATUS_CONTACTED => 'დაკავშირებული',
            self::STATUS_COMPLETED => 'დასრულებული',
            self::STATUS_CANCELLED => 'გაუქმებული',
        ];
    }

    public function landingPage()
    {
        return $this->belongsTo(LandingPage::class);
    }
}
