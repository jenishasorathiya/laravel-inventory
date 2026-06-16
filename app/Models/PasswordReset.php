<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\hasOne;

class PasswordReset extends Model
{
    protected $table = 'password_resets';
    
    protected $fillable = [
        'user_id',
        'token',
        'expires_at',
        'created_at'
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
