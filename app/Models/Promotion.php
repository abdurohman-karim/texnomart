<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'start_date',
        'end_date',
        'product_name',
        'slug',
        'installment_months',
        'price',
        'monthly_payment',
        'cash_discount',
        'note',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($promotion) {
            $promotion->slug = self::makeSlug($promotion->product_name);
        });

        static::updating(function ($promotion) {
            $promotion->slug = self::makeSlug($promotion->product_name);
        });
    }

    protected static function makeSlug($name)
    {
        $translit = Str::slug($name, '-');
        return $translit ?: Str::random(8);
    }
}
