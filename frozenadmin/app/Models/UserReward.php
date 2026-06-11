<?php
// app/Models/UserReward.php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReward extends Model
{
    use HasFactory;
    protected $table = 'user_rewards';

    protected $fillable = [
        'user_id',
        'reward_id',
        'reward_type_id',
        'cycle_id',
        'claimed_status',
        'claimed_at',
        'claimed_update_at',
        // ✅ ADD THE NEW COLUMNS:
        'admin_status',
        'expires_at',
        'extended_by_admin_id',
        'extended_hours',
        'last_extended_at'
    ];
    
    // Optional: Add casts for better data handling
    protected $casts = [
        'claimed_status' => 'boolean',
        'claimed_at' => 'datetime',
        'claimed_update_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_extended_at' => 'datetime',
        'extended_hours' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class, 'reward_id');
    }

    public function rewardType()
    {
        return $this->belongsTo(RewardType::class, 'reward_type_id');
    }
    
    // Optional: Add accessor for status
    public function getStatusAttribute()
    {
        if ($this->admin_status === 'claimed') {
            if ($this->expires_at && $this->expires_at->isPast()) {
                return 'expired';
            }
            return 'active';
        }
        return 'pending';
    }
}