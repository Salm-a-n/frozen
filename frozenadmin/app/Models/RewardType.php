<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardType extends Model
{
   protected $table = 'reward_type';

    protected $fillable = [
        'type',
        'login_id','probability'
    ];

    public function rewards()
    {
        return $this->hasMany(Reward::class, 'reward_type_id');
    }
}
