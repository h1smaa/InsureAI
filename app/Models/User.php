<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function chatExchanges(): HasMany
    {
        return $this->hasMany(ChatExchange::class);
    }


    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
