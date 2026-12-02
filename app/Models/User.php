<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'role_id',
        'division_id',
        'full_name',
        'email',
        'password',
        'phone',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'recipient_user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role?->code === 'admin';
    }

    public function isDivision(): bool
    {
        return $this->role?->code === 'division';
    }

    public function isManagement(): bool
    {
        return $this->role?->code === 'management';
    }
}
