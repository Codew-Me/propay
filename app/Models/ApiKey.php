<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'public_key',
        'secret_key',
        'webhook_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'secret_key',
    ];

    /**
     * Get the merchant that owns the API key
     */
    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    /**
     * Generate a new public key
     */
    public static function generatePublicKey(): string
    {
        return 'pk_' . Str::random(32);
    }

    /**
     * Generate a new secret key
     */
    public static function generateSecretKey(): string
    {
        return 'sk_' . Str::random(64);
    }
}
