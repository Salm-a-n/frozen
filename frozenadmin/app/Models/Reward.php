<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
        'loginid',
        'reward_type_id',
        'message',
    ];

    public function rewardType()
    {
        return $this->belongsTo(RewardType::class, 'reward_type_id');
    }
}
