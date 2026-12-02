<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = ['code', 'name', 'body', 'is_active', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
