<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'crop',
        'market',
        'unit',
        'price_per_unit',
        'quantity_available',
        'status',
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:2',
        'quantity_available' => 'decimal:2',
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
