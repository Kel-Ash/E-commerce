<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'first_name',
        'last_name',
        'city',
        'phone',
        'street_address',
        'state',
        'zip_code',
        'address_type',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    
    public function getFullnameAttribute() {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getFullAddressAttribute() {
        return "{$this->street_address}, {$this->city}, {$this->state} {$this->zip_code}";
    }

    /**
     * Set this address as the default for the user
     */
    public function setAsDefault()
    {
        // Remove default from all other addresses for this user
        self::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        // Set this address as default
        $this->update(['is_default' => true]);
    }
}
