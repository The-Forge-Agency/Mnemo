<?php

use App\Enums\MemorySource;

it('labels sources for the dashboard', function () {
    expect(MemorySource::Ai->label())->toBe('IA')
        ->and(MemorySource::Human->label())->toBe('Humain');
});

it('stores sources as ai and human', function () {
    expect(array_column(MemorySource::cases(), 'value'))->toBe(['ai', 'human']);
});
