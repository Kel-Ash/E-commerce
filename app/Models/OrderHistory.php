<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderHistory extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'action',
        'field_changed',
        'old_value',
        'new_value',
        'user_role',
        'ip_address',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the order that this history belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user who made this change
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted description of the change
     */
    public function getFormattedDescriptionAttribute(): string
    {
        if ($this->description) {
            return $this->description;
        }

        $userName = $this->user ? $this->user->name : 'System';
        $role = $this->user_role ? "({$this->user_role})" : '';
        
        if ($this->field_changed) {
            return "{$userName} {$role} changed {$this->field_changed} from '{$this->old_value}' to '{$this->new_value}'";
        }

        return "{$userName} {$role} {$this->action} the order";
    }
}
