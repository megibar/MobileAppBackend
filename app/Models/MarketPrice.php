<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketPrice extends Model
{
    protected $fillable = [
        'user_id',
        'product',
        'market',
        'price',
        'unit',
        'quantity',
        'date',
        'status',
        'image_asset',
    ];
}
