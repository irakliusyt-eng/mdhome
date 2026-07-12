<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallmentCalculatorSetting extends Model
{
    public const DEFAULT_DISCLAIMER = 'გამოთვლა საორიენტაციოა. საბოლოო პირობები, საპროცენტო განაკვეთი და ყოველთვიური გადასახადი განისაზღვრება ბანკის მიერ განაცხადის განხილვის შემდეგ.';

    protected $fillable = [
        'disclaimer_text',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'disclaimer_text' => self::DEFAULT_DISCLAIMER,
        ]);
    }
}
