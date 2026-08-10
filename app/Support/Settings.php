<?php

namespace App\Support;

use App\Models\GlobalSetting;
use Illuminate\Support\Facades\Cache;

/**
 * Reads global settings through a single cached map so a page render never
 * fires one query per setting. Registered as a singleton (see AppServiceProvider)
 * so the map is also resolved just once per request.
 *
 * Reach it through the global `setting($group, $key, $default)` helper.
 */
class Settings
{
    private const CACHE_KEY = 'global_settings';

    /**
     * In-request memo of the resolved map, so repeated setting() calls in one
     * request don't re-hit the cache store.
     *
     * @var array<string, array<string, string|null>>|null
     */
    private ?array $memo = null;

    public function get(string $group, string $key, mixed $default = null): mixed
    {
        return $this->all()[$group][$key] ?? $default;
    }

    /**
     * The whole settings table as [group => [key => payload]].
     *
     * @return array<string, array<string, string|null>>
     */
    public function all(): array
    {
        return $this->memo ??= Cache::rememberForever(self::CACHE_KEY, function () {
            return GlobalSetting::all()
                ->groupBy('group')
                ->map(fn ($rows) => $rows->pluck('payload', 'key')->all())
                ->all();
        });
    }

    /**
     * Drop the cached map. Called automatically whenever a GlobalSetting is
     * written (see GlobalSetting::booted). Also forgets the resolved singleton
     * so a write followed by a read in the same request sees fresh data.
     */
    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        app()->forgetInstance(self::class);
    }
}
