<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    // Laravel would otherwise pluralise this to "medias".
    protected $table = 'media';

    protected $fillable = [
        'path',
        'disk',
        'original_name',
        'mime_type',
        'size',
        'alt_text',
    ];

    protected $attributes = [
        'disk' => 'public',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    /**
     * Public URL for the stored file, e.g. for <img src>.
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk($this->disk)->url($this->path));
    }
}
