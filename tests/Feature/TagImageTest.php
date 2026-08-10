<?php

use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Models\Tag;
use App\Models\User;
use App\Services\DynamicBlockLoader;

it('stores a tag image from the admin form', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    $this->post(route('admin.tags.store'), [
        'name' => 'React.js',
        'slug' => 'react-js',
        'tag_group' => 'technology',
        'image' => 'media/react.svg',
    ])->assertRedirect();

    expect(Tag::where('slug', 'react-js')->first()->image)->toBe('media/react.svg');
});

it('exposes null image_url when a tag has no image', function () {
    $tag = Tag::create(['name' => 'PHP', 'slug' => 'php', 'tag_group' => 'technology']);

    expect($tag->image_url)->toBeNull();
});

it('shows the tag logo in the tech-stack marquee', function () {
    Tag::create(['name' => 'React.js', 'slug' => 'react-js', 'tag_group' => 'technology', 'image' => 'media/react.svg']);

    $page = PageStructure::create([
        'page_identifier' => 'marquee-test',
        'title' => 'Marquee Test',
        'is_active' => true,
    ]);
    LayoutBlock::create([
        'page_structure_id' => $page->id,
        'block_type' => 'tech_stack_marquee',
        'priority_weight' => 10,
        'is_active' => true,
        'block_meta_json' => ['tag_group' => 'technology'],
    ]);

    $html = app(DynamicBlockLoader::class)->render($page)->toHtml();

    expect($html)->toContain('media/react.svg');
});
