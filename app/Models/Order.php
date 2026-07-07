<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_CALLED = 'called';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_APPROVED = 'approved';
    public const PAYMENT_STATUS_DECLINED = 'declined';
    public const PAYMENT_STATUS_ERROR = 'error';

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
        'amount',
        'currency',
        'flitt_order_id',
        'flitt_payment_id',
        'bog_order_id',
        'credo_order_code',
        'tbc_session_id',
        'payment_status',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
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
