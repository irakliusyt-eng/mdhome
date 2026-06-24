<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_CALLED = 'called';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'product_id',
        'landing_page_id',
        'source',
        'type',
        'status',
        'product_title',
        'customer_name',
        'customer_phone',
        'customer_city',
        'delivery_address',
        'payment_method',
        'bank',
        'months',
        'comment',
        'admin_note',
        'sms_status',
        'called_at',
        'approved_at',
        'rejected_at',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_CALLED => 'Called',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function landingPage()
    {
        return $this->belongsTo(LandingPage::class);
    }
}
