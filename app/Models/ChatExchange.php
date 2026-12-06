<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatExchange extends Model
{
    protected $fillable = ['question', 'answer', 'context'];

    protected function casts(): array
    {
        return ['context' => 'array'];
    }
}
