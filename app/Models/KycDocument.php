<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KycDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'document_type',
        'document_url',
        'approved',
        'rejection_reason',
    ];

    protected $casts = [
        'approved' => 'boolean',
    ];

    /**
     * Get the merchant that owns the KYC document
     */
    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }
}
