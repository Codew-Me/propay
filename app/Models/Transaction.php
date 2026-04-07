<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'order_id',
        'amount',
        'fee_amount',
        'net_amount',
        'currency',
        'status',
        'payment_method',
        'customer_email',
        'customer_name',
        'failure_reason',
        'is_settled',
        'settled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'is_settled' => 'boolean',
        'settled_at' => 'datetime',
    ];

    /**
     * Get the merchant that owns the transaction
     */
    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    /**
     * Scope for completed transactions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for unsettled transactions
     */
    public function scopeUnsettled($query)
    {
        return $query->where('is_settled', false)->where('status', 'completed');
    }
}
