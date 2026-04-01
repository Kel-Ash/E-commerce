<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'verification_token',
        'status',
        'verified_at',
        'subscribed_at',
        'unsubscribed_at',
        'ip_address',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'subscribed_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];

    /**
     * Generate verification token
     */
    public static function generateToken()
    {
        return Str::random(64);
    }

    /**
     * Check if subscriber is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if subscriber is pending verification
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Verify subscriber
     */
    public function verify()
    {
        $this->update([
            'status' => 'active',
            'verified_at' => now(),
            'subscribed_at' => now(),
            'verification_token' => null,
        ]);
    }

    /**
     * Unsubscribe
     */
    public function unsubscribe()
    {
        $this->update([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ]);
    }

    /**
     * Scope to get only active subscribers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get pending subscribers
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
