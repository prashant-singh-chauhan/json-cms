<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationItem extends Model
{
    protected $fillable = [
        'navigation_menu_id', 'parent_id', 'title', 'routing_slug', 'priority_weight',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'navigation_menu_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('priority_weight');
    }

    /**
     * Absolute URL for this item. A leading slash or full URL is used as-is;
     * otherwise the site-relative routing_slug is turned into a full URL.
     */
    public function url(): string
    {
        $slug = (string) $this->routing_slug;

        if ($slug === '' || $slug === '/') {
            return url('/');
        }

        if (str_starts_with($slug, 'http://') || str_starts_with($slug, 'https://')) {
            return $slug;
        }

        return url($slug);
    }
}
