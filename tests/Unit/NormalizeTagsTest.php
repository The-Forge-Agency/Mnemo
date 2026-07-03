<?php

use App\Models\Memory;

it('trims, lowercases and strips the leading hash from tags', function () {
    expect(Memory::normalizeTags([' #Stripe ', 'ARCHI', '#paiement']))
        ->toBe(['stripe', 'archi', 'paiement']);
});

it('deduplicates tags after normalization', function () {
    expect(Memory::normalizeTags(['stripe', '#Stripe', ' STRIPE ']))
        ->toBe(['stripe']);
});

it('drops empty and non-string tags', function () {
    expect(Memory::normalizeTags(['', '   ', '#', 42, null, ['nested'], 'ok']))
        ->toBe(['ok']);
});

it('returns an empty list for null input', function () {
    expect(Memory::normalizeTags(null))->toBe([]);
});
