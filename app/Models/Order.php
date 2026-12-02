<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'order_date',
        'customer_id',
        'category_id',
        'title',
        'target_date',
        'notes',
        'overall_status',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'target_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class)->orderByDesc('created_at');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(ItemStatusLog::class)->orderByDesc('created_at');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function crmInteractions(): HasMany
    {
        return $this->hasMany(CrmInteraction::class)->orderByDesc('created_at');
    }

    public function progressSummary(): string
    {
        $items = $this->items;
        if ($items->isEmpty()) {
            return $this->overallStatusLabel();
        }
        $counts = [];
        foreach ($items as $item) {
            $name = strtolower($item->status?->name ?? 'status');
            $counts[$name] = ($counts[$name] ?? 0) + 1;
        }
        $parts = [];
        foreach ($counts as $label => $count) {
            $parts[] = "{$count} {$label}";
        }
        return implode('; ', $parts) . ' — ' . $this->overallStatusLabel();
    }

    public function overallStatusLabel(): string
    {
        return match ($this->overall_status) {
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Dalam Proses',
        };
    }
}
