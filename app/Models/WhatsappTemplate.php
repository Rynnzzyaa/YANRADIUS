<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappTemplate extends Model
{
    protected $fillable = ['key', 'name', 'body', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
