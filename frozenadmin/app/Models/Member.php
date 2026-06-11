<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['login_id', 'name', 'balance'];

    public function user()
    {
        return $this->belongsTo(User::class, 'login_id');
    }
}
