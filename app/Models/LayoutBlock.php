<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayoutBlock extends Model
{
    protected $fillable = [
        'page_structure_id',
        'block_type',
        'priority_weight',
        'is_active',
        'block_meta_json',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            // Each block partial reads its content out of this array.
            'block_meta_json' => 'array',
        ];
    }

    public function pageStructure(): BelongsTo
    {
        return $this->belongsTo(PageStructure::class);
    }

    /**
     * Only blocks the engine should render.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
