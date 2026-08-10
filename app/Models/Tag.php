<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tag extends Model
{
    protected $fillable = [
        'slug', 'name', 'tag_group', 'image',
    ];

    /** Filter to one group, e.g. 'technology' or 'industry'. */
    public function scopeGroup(Builder $query, string $group): Builder
    {
        return $query->where('tag_group', $group);
    }

    /** Public URL for the tag's image, or null when it has none. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => filled($this->image) ? Storage::url($this->image) : null);
    }
}
