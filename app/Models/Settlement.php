<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'total_amount',
        'platform_fee',
        'merchant_amount',
        'transaction_count',
        'status',
        'notes',
        'settled_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'merchant_amount' => 'decimal:2',
        'settled_at' => 'datetime',
    ];

    /**
     * Get the merchant that owns the settlement
     */
    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }
}
