<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemStatus extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'division_id',
        'sort_order',
        'is_terminal_done',
        'is_terminal_cancelled',
        'is_active',
    ];

    protected $casts = [
        'is_terminal_done' => 'boolean',
        'is_terminal_cancelled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
