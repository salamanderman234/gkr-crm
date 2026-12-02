<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = ['code', 'name', 'default_division_id', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function defaultDivision(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'default_division_id');
    }
}
