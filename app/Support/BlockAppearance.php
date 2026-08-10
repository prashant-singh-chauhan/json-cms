<?php

namespace App\Support;

/**
 * Resolves readable text colours for a block, given its meta and background token.
 *
 * Text-heavy blocks (hero, page_header, rich_text, cta_band) render their own
 * headings in the section slot, so they can't rely on x-ui.section's heading
 * styling. This keeps their contrast logic in one place: light text on a dark or
 * image background, dark text on a light one, or the admin's custom text colour.
 */
class BlockAppearance
{
    /**
     * @param  array<string, mixed>  $meta
     * @return array{heading: string, muted: string, style: string, custom: bool}
     */
    public static function text(array $meta, string $background = 'default'): array
    {
        $onDark = $background === 'dark' || ! empty($meta['background_image']);
        $custom = ! empty($meta['text_color']);

        return [
            // Utility classes for the default (no custom colour) case.
            'heading' => $custom ? '' : ($onDark ? 'text-white' : 'text-wr-navy'),
            'muted' => $custom ? 'opacity-80' : ($onDark ? 'text-white/80' : 'text-wr-body/70'),
            // Inline style + flag, for @style([$t['style'] => $t['custom']]).
            'style' => $custom ? 'color: '.$meta['text_color'] : '',
            'custom' => $custom,
        ];
    }
}
