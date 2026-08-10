<?php

namespace App\Models;

use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;

class GlobalSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value_type',
        'payload',
    ];

    /**
     * Any write to a setting invalidates the cached settings map, so
     * `setting()` reflects the change on the very next request.
     */
    protected static function booted(): void
    {
        static::saved(fn () => Settings::flush());
        static::deleted(fn () => Settings::flush());
    }
}
