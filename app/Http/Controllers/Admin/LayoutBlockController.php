<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LayoutBlockRequest;
use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Support\BlockRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayoutBlockController extends Controller
{
    /**
     * A catalogue of every block type — what it does and its meta shape.
     */
    public function reference(): View
    {
        return view('admin.blocks.reference', [
            'blocks' => BlockRegistry::all(),
            'appearanceFields' => BlockRegistry::appearanceFields(),
        ]);
    }

    public function create(PageStructure $page): View
    {
        // New blocks land after the current last one.
        $block = new LayoutBlock([
            'priority_weight' => (int) $page->layoutBlocks()->max('priority_weight') + 10,
        ]);

        return view('admin.blocks.create', ['page' => $page, 'block' => $block]);
    }

    public function store(LayoutBlockRequest $request, PageStructure $page): RedirectResponse
    {
        $page->layoutBlocks()->create($this->blockAttributes($request));

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Block added.');
    }

    public function edit(LayoutBlock $block): View
    {
        return view('admin.blocks.edit', ['page' => $block->pageStructure, 'block' => $block]);
    }

    public function update(LayoutBlockRequest $request, LayoutBlock $block): RedirectResponse
    {
        $block->update($this->blockAttributes($request));

        return redirect()
            ->route('admin.pages.edit', $block->page_structure_id)
            ->with('success', 'Block updated.');
    }

    public function destroy(LayoutBlock $block): RedirectResponse
    {
        $pageId = $block->page_structure_id;
        $block->delete();

        return redirect()
            ->route('admin.pages.edit', $pageId)
            ->with('success', 'Block deleted.');
    }

    /**
     * Flip a block's active state without opening the editor.
     */
    public function toggle(LayoutBlock $block): RedirectResponse
    {
        $block->update(['is_active' => ! $block->is_active]);

        return redirect()
            ->route('admin.pages.edit', $block->page_structure_id)
            ->with('success', $block->is_active ? 'Block activated.' : 'Block deactivated.');
    }

    /**
     * Move a block one step up or down by swapping weights with its neighbour.
     */
    public function move(LayoutBlock $block, string $direction): RedirectResponse
    {
        $isUp = $direction === 'up';

        $neighbour = $block->pageStructure->layoutBlocks()
            ->where('id', '!=', $block->id)
            ->where('priority_weight', $isUp ? '<=' : '>=', $block->priority_weight)
            ->orderBy('priority_weight', $isUp ? 'desc' : 'asc')
            ->first();

        if ($neighbour) {
            // Swap the two weights so the pair changes order.
            [$block->priority_weight, $neighbour->priority_weight] = [$neighbour->priority_weight, $block->priority_weight];
            $block->save();
            $neighbour->save();
        }

        return redirect()->route('admin.pages.edit', $block->page_structure_id);
    }

    /** Reserved meta keys driven by the shared "Appearance" fields. */
    private const APPEARANCE_KEYS = ['background_color', 'text_color', 'accent_color', 'background_image'];

    /** Top-level meta keys driven by the shared "Content image" fields. */
    private const CONTENT_KEYS = ['image', 'image_alt'];

    /**
     * Shared mapping from request to stored columns. The meta textarea holds a
     * JSON string; decode it so the array cast doesn't double-encode, then fold
     * the shared Appearance and Content-image fields into the same meta array.
     *
     * @return array<string, mixed>
     */
    private function blockAttributes(LayoutBlockRequest $request): array
    {
        $validated = $request->validated();
        $meta = json_decode($validated['block_meta_json'] ?? '', true) ?: [];

        // A filled shared field is stored on the block meta; a cleared one is removed,
        // so the block falls back to its default look.
        foreach (self::APPEARANCE_KEYS as $key) {
            $this->foldMeta($meta, $key, $request->input("appearance.$key"));
        }

        foreach (self::CONTENT_KEYS as $key) {
            $this->foldMeta($meta, $key, $request->input($key));
        }

        $validated['block_meta_json'] = $meta;
        unset($validated['appearance'], $validated['image'], $validated['image_alt']);

        return $validated;
    }

    /**
     * Set a meta key when the value is present, or remove it when cleared.
     *
     * @param  array<string, mixed>  $meta
     */
    private function foldMeta(array &$meta, string $key, mixed $value): void
    {
        if (filled($value)) {
            $meta[$key] = $value;
        } else {
            unset($meta[$key]);
        }
    }
}
