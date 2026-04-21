<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'item_name', 'description', 
        'amount', 'quantity', 'total_amount', 'purchase_date', 
        'payment_method', 'store_name', 'receipt_image'
    ];
    
    protected $casts = [
        'purchase_date' => 'date',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];
    
    protected static function booted()
    {
        static::saving(function ($purchase) {
            $purchase->total_amount = $purchase->amount * $purchase->quantity;
        });
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}