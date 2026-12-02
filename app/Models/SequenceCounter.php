<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SequenceCounter extends Model {
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['key', 'last_value'];
}
