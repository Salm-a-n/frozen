<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGameReward extends Model
{
    protected $table = 'user_game_rewards';

     protected $fillable = [
        'user_id',
         'game_level',
        'reward_name',
        'reward_claimed_at',
        'expired'
    ];
  

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
