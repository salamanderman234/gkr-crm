<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    const CREATED_AT = null;

    protected $fillable = ['key', 'value', 'updated_by'];

    public static function getMap(): array
    {
        return static::query()->pluck('value', 'key')->toArray();
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }
}
