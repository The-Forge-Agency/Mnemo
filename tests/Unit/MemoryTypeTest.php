<?php

use App\Enums\MemoryType;

it('exposes exactly the six memory types of the brief', function () {
    expect(MemoryType::values())->toBe([
        'decision',
        'convention',
        'preference',
        'todo',
        'reference',
        'fact',
    ]);
});

it('has a label, plural label, badge classes and description for every type', function () {
    foreach (MemoryType::cases() as $type) {
        expect($type->label())->not->toBe('')
            ->and($type->pluralLabel())->not->toBe('')
            ->and($type->badgeClasses())->toContain('text-')
            ->and($type->badgeClasses())->toContain('bg-')
            ->and($type->description())->not->toBe('');
    }
});

it('uses the charte colors for the four main type badges', function () {
    expect(MemoryType::Decision->badgeClasses())->toContain('type-decision')
        ->and(MemoryType::Convention->badgeClasses())->toContain('type-convention')
        ->and(MemoryType::Preference->badgeClasses())->toContain('type-preference')
        ->and(MemoryType::Todo->badgeClasses())->toContain('type-todo');
});
