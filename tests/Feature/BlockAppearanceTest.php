<?php

use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Models\User;
use App\Services\DynamicBlockLoader;

/*
 * The shared "Appearance" fields (background colour/image, text colour, accent)
 * are folded into each block's meta on save and applied when the block renders.
 */
function adminActing(): void
{
    test()->actingAs(User::factory()->create(['is_admin' => true]));
}

function page(): PageStructure
{
    return PageStructure::create([
        'page_identifier' => 'appearance-test',
        'title' => 'Appearance Test',
        'is_active' => true,
    ]);
}

it('folds appearance fields into block meta on store', function () {
    adminActing();
    $page = page();

    $this->post(route('admin.blocks.store', $page), [
        'block_type' => 'hero',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => json_encode(['heading' => 'Hello']),
        'appearance' => [
            'background_color' => '#0B1F3A',
            'text_color' => '#FFFFFF',
            'accent_color' => '#FFB020',
            'background_image' => 'media/hero.jpg',
        ],
    ])->assertRedirect(route('admin.pages.edit', $page));

    $meta = $page->layoutBlocks()->first()->block_meta_json;

    expect($meta)->toMatchArray([
        'heading' => 'Hello',
        'background_color' => '#0B1F3A',
        'text_color' => '#FFFFFF',
        'accent_color' => '#FFB020',
        'background_image' => 'media/hero.jpg',
    ]);
});

it('clears an appearance field when submitted blank', function () {
    adminActing();
    $page = page();
    $block = $page->layoutBlocks()->create([
        'block_type' => 'hero',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => ['heading' => 'Hi', 'accent_color' => '#FFB020'],
    ]);

    $this->put(route('admin.blocks.update', $block), [
        'block_type' => 'hero',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => json_encode(['heading' => 'Hi']),
        'appearance' => ['accent_color' => ''],
    ])->assertRedirect();

    expect($block->refresh()->block_meta_json)->not->toHaveKey('accent_color');
});

it('rejects a non-hex colour', function () {
    adminActing();
    $page = page();

    $this->from(route('admin.blocks.create', $page))
        ->post(route('admin.blocks.store', $page), [
            'block_type' => 'hero',
            'priority_weight' => 10,
            'is_active' => true,
            'block_meta_json' => '{}',
            'appearance' => ['background_color' => 'red'],
        ])
        ->assertSessionHasErrors('appearance.background_color');

    expect($page->layoutBlocks()->count())->toBe(0);
});

it('gives header text a light colour over a background image', function () {
    $page = page();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'page_header',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [
            'heading' => 'Over Image',
            'subheading' => 'Should be readable',
            'background_image' => 'media/bg.jpg',
        ],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    // Both the heading and the muted subheading go light, not the default dark body colour.
    expect($html)->toContain('text-white')
        ->not->toContain('text-wr-body/70');
});

it('falls back to initials when a team member has no photo', function () {
    $page = page();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'team_grid',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [
            'members' => [['name' => 'Aarav Gupta', 'role' => 'Founder']],
        ],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('AG')            // initials
        ->not->toContain('<img');             // no empty photo tag
});

it('folds the content image and alt into block meta on store', function () {
    adminActing();
    $page = page();

    $this->post(route('admin.blocks.store', $page), [
        'block_type' => 'rich_text',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => json_encode(['body' => '<p>Hi</p>']),
        'image' => 'media/feature.jpg',
        'image_alt' => 'A feature illustration',
    ])->assertRedirect();

    $meta = $page->layoutBlocks()->first()->block_meta_json;

    expect($meta)->toMatchArray([
        'image' => 'media/feature.jpg',
        'image_alt' => 'A feature illustration',
    ]);
});

it('renders the block content image when set', function () {
    $page = page();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'rich_text',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => ['body' => '<p>Body</p>', 'image' => 'media/feature.jpg', 'image_alt' => 'Alt here'],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('media/feature.jpg')
        ->toContain('Alt here');
});

it('renders a card image when one is provided', function () {
    $page = page();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'value_grid',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [
            'values' => [['title' => 'Speed', 'text' => 'Fast sites', 'image' => 'media/icon.png']],
        ],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('media/icon.png');
});

it('applies the background colour and accent when the block renders', function () {
    $page = page();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'hero',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [
            'heading' => 'Styled',
            'background_color' => '#123456',
            'accent_color' => '#ffb020',
            'primary_button' => ['label' => 'Go', 'url' => '/'],
        ],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('background-color: #123456')
        ->toContain('--wr-accent: #ffb020');
});
