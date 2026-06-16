<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    public function user()
    {
        return $this->hasMany(User::class);
    }
}
