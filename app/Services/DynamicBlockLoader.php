<?php

namespace App\Services;

use App\Models\LayoutBlock;
use App\Models\PageStructure;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;

/**
 * Turns a page's stored blocks into HTML.
 *
 * For each active block (already ordered by priority_weight), it resolves the
 * block_type to a Blade partial at resources/views/blocks/_{type}.blade.php and
 * renders it with the block's meta. Unknown block types — ones with no matching
 * partial — are skipped so a stray/legacy block can never take the page down.
 */
class DynamicBlockLoader
{
    public function render(PageStructure $page): HtmlString
    {
        $html = $page->layoutBlocks()
            ->active()
            ->get()
            ->map(fn (LayoutBlock $block) => $this->renderBlock($block))
            ->filter()
            ->implode('');

        return new HtmlString($html);
    }

    /**
     * Render one block, or return null if its type has no partial.
     */
    private function renderBlock(LayoutBlock $block): ?string
    {
        $partial = $this->partialFor($block->block_type);

        if (! View::exists($partial)) {
            return null;
        }

        return View::make($partial, [
            'block' => $block,
            'meta' => $block->block_meta_json ?? [],
        ])->render();
    }

    /**
     * The view name for a block type, e.g. 'hero' => 'blocks._hero'.
     */
    public function partialFor(string $blockType): string
    {
        return 'blocks._'.$blockType;
    }
}
