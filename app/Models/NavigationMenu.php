<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationMenu extends Model
{
    protected $fillable = [
        'menu_location', 'name', 'is_active',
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

    /** Every item in the menu, ordered. */
    public function items(): HasMany
    {
        return $this->hasMany(NavigationItem::class)->orderBy('priority_weight');
    }

    /** Top-level items only (parent_id null), ordered — used by the seeder and renderer. */
    public function rootItems(): HasMany
    {
        return $this->hasMany(NavigationItem::class)->whereNull('parent_id')->orderBy('priority_weight');
    }
}
