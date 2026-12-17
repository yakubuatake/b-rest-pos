<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'shop_name',
        'shop_address',
        'phone',
        'receipt_footer',
        'theme',
        'currency',
        'receipt_size',
        'low_stock_threshold',
    ];
}