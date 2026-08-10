<?php

use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Services\DynamicBlockLoader;

/*
 * The block engine (DynamicBlockLoader) must render active blocks in
 * priority_weight order, skip inactive ones, and ignore unknown block types.
 */
function makePage(): PageStructure
{
    return PageStructure::create([
        'page_identifier' => 'engine-test',
        'title' => 'Engine Test',
        'is_active' => true,
    ]);
}

function addBlock(PageStructure $page, string $body, int $weight, bool $active = true): LayoutBlock
{
    return LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'rich_text',
        'priority_weight' => $weight,
        'is_active' => $active,
        'block_meta_json' => ['body' => $body],
    ]);
}

it('renders blocks in priority_weight order', function () {
    $page = makePage();
    addBlock($page, 'SECOND-BLOCK', 20);
    addBlock($page, 'FIRST-BLOCK', 10);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect(strpos($html, 'FIRST-BLOCK'))->toBeLessThan(strpos($html, 'SECOND-BLOCK'));
});

it('skips inactive blocks', function () {
    $page = makePage();
    addBlock($page, 'VISIBLE-BLOCK', 10);
    addBlock($page, 'HIDDEN-BLOCK', 20, active: false);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('VISIBLE-BLOCK')
        ->not->toContain('HIDDEN-BLOCK');
});

it('skips unknown block types instead of erroring', function () {
    $page = makePage();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'no_such_block_type',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [],
    ]);
    addBlock($page, 'REAL-BLOCK', 20);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('REAL-BLOCK');
});

it('reflects block order and toggling on the rendered page', function () {
    $page = makePage();
    $page->update(['page_identifier' => 'contact']); // has a public route via byIdentifier
    addBlock($page, 'ALPHA-CONTENT', 10);
    $hidden = addBlock($page, 'OMEGA-CONTENT', 20);

    $this->get('/contact')
        ->assertSuccessful()
        ->assertSee('ALPHA-CONTENT', false)
        ->assertSee('OMEGA-CONTENT', false);

    $hidden->update(['is_active' => false]);

    $this->get('/contact')
        ->assertSuccessful()
        ->assertSee('ALPHA-CONTENT', false)
        ->assertDontSee('OMEGA-CONTENT', false);
});
