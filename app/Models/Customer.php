<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'company_brand',
        'whatsapp_number',
        'email',
        'address',
        'notes',
        'segment',
        'preferences',
        'created_by',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->orderByDesc('order_date')->orderByDesc('id');
    }

    public function crmInteractions(): HasMany
    {
        return $this->hasMany(CrmInteraction::class)->orderByDesc('created_at');
    }
}
