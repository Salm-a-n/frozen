<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardCode extends Model
{
protected $table = 'reward_codes';
protected $fillable = ['code', 'is_claimed', 'claimed_at','rewareward_id','is_verified','claim_token','token_expires_at'];
public $timestamps = true;
}
