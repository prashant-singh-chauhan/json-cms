<?php

use App\Models\PageStructure;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('derives the page identifier from the title when left blank', function () {
    $this->post(route('admin.pages.store'), [
        'title' => 'Our Leadership Team',
        'page_identifier' => '',
        'is_active' => true,
    ])->assertRedirect();

    expect(PageStructure::where('page_identifier', 'our-leadership-team')->exists())->toBeTrue();
});

it('keeps an explicit identifier as typed', function () {
    $this->post(route('admin.pages.store'), [
        'title' => 'Spring Campaign',
        'page_identifier' => 'lp:spring-2026',
        'is_active' => true,
    ])->assertRedirect();

    expect(PageStructure::where('page_identifier', 'lp:spring-2026')->exists())->toBeTrue();
});

it('still requires a title', function () {
    $this->from(route('admin.pages.create'))
        ->post(route('admin.pages.store'), [
            'title' => '',
            'page_identifier' => '',
        ])
        ->assertSessionHasErrors('title');

    expect(PageStructure::count())->toBe(0);
});
