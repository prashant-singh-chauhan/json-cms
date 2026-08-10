<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * Read a site-wide setting, e.g. setting('contact', 'whatsapp_number').
     * Backed by a cached map, so it is cheap to call many times per page.
     */
    function setting(string $group, string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($group, $key, $default);
    }
}
