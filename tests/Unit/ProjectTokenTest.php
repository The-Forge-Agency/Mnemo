<?php

use App\Models\Project;

it('generates prj_ prefixed 128-bit tokens', function () {
    $token = Project::generateToken();

    expect($token)->toStartWith('prj_')
        ->and(strlen($token))->toBe(4 + 32)
        ->and(preg_match('/^prj_[0-9a-f]{32}$/', $token))->toBe(1);
});

it('never generates the same token twice', function () {
    $tokens = collect(range(1, 100))->map(fn () => Project::generateToken());

    expect($tokens->unique())->toHaveCount(100);
});
