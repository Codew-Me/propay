<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role',
        'business_name',
        'owner_name',
        'email',
        'phone',
        'business_type',
        'password',
        'status',
        'email_verification_token',
        'password_reset_token',
        'password_reset_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_reset_expires_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is merchant
     */
    public function isMerchant(): bool
    {
        return $this->role === 'merchant';
    }

    /**
     * Check if user is customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Check if merchant is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Relationships
     */
    public function kycDocuments()
    {
        return $this->hasMany(KycDocument::class, 'merchant_id');
    }

    public function apiKeys()
    {
        return $this->hasMany(ApiKey::class, 'merchant_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'merchant_id');
    }

    public function settlements()
    {
        return $this->hasMany(Settlement::class, 'merchant_id');
    }

    public function activeApiKey()
    {
        return $this->hasOne(ApiKey::class, 'merchant_id')->where('is_active', true);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->latestOfMany();
    }

    public function currentPackage()
    {
        return $this->hasOneThrough(
            Package::class,
            Subscription::class,
            'user_id',
            'id',
            'id',
            'package_id'
        )->where('subscriptions.status', 'active')
         ->where(function($query) {
             $query->whereNull('subscriptions.expires_at')
                   ->orWhere('subscriptions.expires_at', '>', now());
         });
    }
}
