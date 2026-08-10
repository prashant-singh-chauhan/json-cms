<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageStructure extends Model
{
    protected $fillable = [
        'page_identifier',
        'title',
        'meta_title',
        'meta_description',
        'is_active',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * The blocks that make up this page, already in render order.
     */
    public function layoutBlocks(): HasMany
    {
        return $this->hasMany(LayoutBlock::class)->orderBy('priority_weight');
    }

    /**
     * Only pages that should be reachable on the frontend.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
