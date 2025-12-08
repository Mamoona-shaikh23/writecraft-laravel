<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variety extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'price',
        'stock',
        'sku',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationship: Variety belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scope for active varieties
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for in-stock varieties
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
