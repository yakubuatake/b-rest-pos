<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'barcode',
        'cost_price',
        'selling_price',
        'stock_quantity',
        'unit',
        'image'
    ];
}