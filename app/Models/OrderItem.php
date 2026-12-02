<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'item_name',
        'category_id',
        'quantity',
        'unit',
        'division_id',
        'status_id',
        'target_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'float',
        'target_date' => 'date',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ItemStatus::class, 'status_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class)->orderByDesc('created_at');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(ItemStatusLog::class)->orderByDesc('created_at');
    }
}
