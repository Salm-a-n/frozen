<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class GameSession extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'game_sessions'; // or game_sessions (recommended)
      public $timestamps = false;

    protected $fillable = [
        'uuid',
        'game_level',
        'reward_name',
        'reward_claimed_at',
        'expired'
    ];

    public function member()
    {
        return $this->hasOne(Member::class, 'uuid', 'uuid');
    }
}
