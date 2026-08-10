<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Generates lightweight, on-brand SVG placeholder images at seed time and stores
 * them on the public disk (so `Storage::url()` resolves them), registering each in
 * the Media library. This keeps the demo self-contained — no binary assets in the
 * repo — while giving every block a real image to show. Replace these with real
 * photography before launch; the paths stay the same.
 *
 * The images are purely graphical (gradients, abstract shapes, silhouettes) — no
 * text labels. The $label argument only drives the filename, alt text, and a stable
 * per-image variation, so the same label always yields the same picture.
 *
 * Each helper returns the storage path to drop straight into seeder meta.
 */
class DemoImages
{
    private const NAVY = '#0B1F3A';

    private const TEAL = '#00C2A8';

    private const BG = '#F7F9FC';

    /** A wide banner (hero / header / CTA backgrounds). */
    public static function banner(string $label): string
    {
        $slug = Str::slug($label);

        return self::put("seed/banner-{$slug}.svg", self::svgBanner($label, 1600, 900), $label.' banner');
    }

    /** A 3:2 cover image (case studies, blog posts, content images). */
    public static function cover(string $label): string
    {
        $slug = Str::slug($label);

        return self::put("seed/cover-{$slug}.svg", self::svgBanner($label, 1200, 800), $label.' cover');
    }

    /** A square portrait silhouette. */
    public static function avatar(string $name): string
    {
        $slug = Str::slug($name);
        $palette = [self::NAVY, self::TEAL, '#2563EB', '#7C3AED', '#DB2777', '#059669', '#D97706', '#0891B2'];
        $bg = $palette[self::hash($name) % count($palette)];

        return self::put("seed/person-{$slug}.svg", self::svgAvatar($bg), $name);
    }

    /** A rounded icon tile with an abstract mark (value / process-step icons). */
    public static function icon(string $label): string
    {
        $slug = Str::slug($label);

        return self::put("seed/icon-{$slug}.svg", self::svgIcon($label), $label.' icon');
    }

    /** A small logo tile with an abstract mark (technology tags). */
    public static function logo(string $label): string
    {
        $slug = Str::slug($label);

        return self::put("seed/logo-{$slug}.svg", self::svgLogo($label), $label.' logo');
    }

    /* -------------------------------------------------- */

    private static function put(string $path, string $svg, string $name): string
    {
        $disk = Storage::disk('public');

        // Always rewrite so regenerated art (e.g. after a design tweak) replaces the old file.
        $disk->put($path, $svg);

        Media::updateOrCreate(
            ['path' => $path],
            [
                'disk' => 'public',
                'original_name' => $name,
                'mime_type' => 'image/svg+xml',
                'size' => strlen($svg),
                'alt_text' => $name,
            ],
        );

        return $path;
    }

    private static function hash(string $seed): int
    {
        return abs(crc32($seed));
    }

    private static function svgBanner(string $seed, int $w, int $h): string
    {
        $n = self::hash($seed);
        $navy = self::NAVY;
        $teal = self::TEAL;

        // Two translucent circles and a diagonal band, positioned from the seed so
        // every banner is distinct but reproducible.
        $cx1 = (int) round($w * (0.12 + ($n % 40) / 100));
        $cy1 = (int) round($h * (0.10 + (($n >> 3) % 35) / 100));
        $r1 = (int) round($h * (0.40 + (($n >> 6) % 30) / 100));
        $cx2 = (int) round($w * (0.60 + (($n >> 9) % 35) / 100));
        $cy2 = (int) round($h * (0.55 + (($n >> 11) % 35) / 100));
        $r2 = (int) round($h * (0.22 + (($n >> 13) % 22) / 100));
        $bandY = (int) round($h * (0.20 + (($n >> 4) % 50) / 100));

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-hidden="true">
          <defs>
            <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="{$navy}"/>
              <stop offset="1" stop-color="{$teal}"/>
            </linearGradient>
          </defs>
          <rect width="{$w}" height="{$h}" fill="url(#g)"/>
          <g fill="#ffffff" opacity="0.07">
            <circle cx="{$cx1}" cy="{$cy1}" r="{$r1}"/>
            <circle cx="{$cx2}" cy="{$cy2}" r="{$r2}"/>
          </g>
          <rect x="0" y="{$bandY}" width="{$w}" height="{$h}" fill="#ffffff" opacity="0.04" transform="rotate(-8 {$cx1} {$cy1})"/>
        </svg>
        SVG;
    }

    private static function svgAvatar(string $bg): string
    {
        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="400" height="400" role="img" aria-hidden="true">
          <rect width="400" height="400" fill="{$bg}"/>
          <g fill="#ffffff" opacity="0.9">
            <circle cx="200" cy="150" r="72"/>
            <path d="M56 360 C56 268 140 244 200 244 C260 244 344 268 344 360 Z"/>
          </g>
        </svg>
        SVG;
    }

    private static function svgIcon(string $seed): string
    {
        $navy = self::NAVY;
        $teal = self::TEAL;
        $mark = match (self::hash($seed) % 4) {
            0 => '<circle cx="120" cy="120" r="52" fill="'.$navy.'"/>',
            1 => '<rect x="72" y="72" width="96" height="96" rx="20" fill="'.$navy.'"/>',
            2 => '<circle cx="120" cy="120" r="50" fill="none" stroke="'.$navy.'" stroke-width="22"/>',
            default => '<path d="M120 66 L176 174 L64 174 Z" fill="'.$navy.'"/>',
        };

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240" role="img" aria-hidden="true">
          <rect width="240" height="240" rx="52" fill="{$teal}"/>
          {$mark}
        </svg>
        SVG;
    }

    private static function svgLogo(string $seed): string
    {
        $bg = self::BG;
        $navy = self::NAVY;
        $teal = self::TEAL;
        $mark = match (self::hash($seed) % 4) {
            0 => '<circle cx="80" cy="80" r="34" fill="'.$navy.'"/>',
            1 => '<rect x="46" y="46" width="68" height="68" rx="16" fill="'.$navy.'"/>',
            2 => '<circle cx="80" cy="80" r="32" fill="none" stroke="'.$navy.'" stroke-width="16"/>',
            default => '<path d="M80 42 L118 118 L42 118 Z" fill="'.$navy.'"/>',
        };

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 160" width="160" height="160" role="img" aria-hidden="true">
          <rect width="160" height="160" rx="32" fill="{$bg}"/>
          <rect width="160" height="8" y="152" fill="{$teal}"/>
          {$mark}
        </svg>
        SVG;
    }
}
