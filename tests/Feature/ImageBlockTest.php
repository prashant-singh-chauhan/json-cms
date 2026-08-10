<?php

use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Services\DynamicBlockLoader;

function imagePage(): PageStructure
{
    return PageStructure::create([
        'page_identifier' => 'image-block-test',
        'title' => 'Image Block Test',
        'is_active' => true,
    ]);
}

it('renders a standalone image block with caption', function () {
    $page = imagePage();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'image',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => ['image' => 'media/story.jpg', 'image_alt' => 'Our team', 'caption' => 'At work', 'width' => 'wide'],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('media/story.jpg')
        ->toContain('Our team')
        ->toContain('At work')
        ->toContain('max-w-5xl');
});

it('renders nothing for an image block with no image', function () {
    $page = imagePage();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'image',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => [],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->not->toContain('<figure');
});

it('wraps rich_text in the wr-prose layer so inline images style up', function () {
    $page = imagePage();
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'rich_text',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => ['heading' => 'Policy', 'body' => '<p>Intro</p><img src="/storage/media/mid.jpg" alt="mid"><p>More</p>'],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('wr-prose')
        ->toContain('/storage/media/mid.jpg');
});
