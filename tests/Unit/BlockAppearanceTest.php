<?php

use App\Support\BlockAppearance;

it('uses dark text on a light background', function () {
    $text = BlockAppearance::text([], 'default');

    expect($text['heading'])->toBe('text-wr-navy')
        ->and($text['custom'])->toBeFalse();
});

it('uses light text on a dark background', function () {
    expect(BlockAppearance::text([], 'dark')['heading'])->toBe('text-white');
});

it('uses light text when a background image is set', function () {
    $text = BlockAppearance::text(['background_image' => 'media/bg.jpg'], 'default');

    expect($text['heading'])->toBe('text-white');
});

it('emits an inline colour when a custom text colour is set', function () {
    $text = BlockAppearance::text(['text_color' => '#ff8800'], 'dark');

    expect($text['custom'])->toBeTrue()
        ->and($text['style'])->toBe('color: #ff8800')
        ->and($text['heading'])->toBe('');
});
