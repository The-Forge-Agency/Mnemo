<?php

use App\Models\Memory;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

it('builds a ready-to-paste mcp.json config', function () {
    $project = Project::factory()->create();

    $config = json_decode($project->mcpConfig(), true);

    expect($config['mcpServers']['mnemo']['type'])->toBe('http')
        ->and($config['mcpServers']['mnemo']['url'])->toBe($project->mcpUrl())
        ->and($project->mcpUrl())->toContain('/mcp/'.$project->token);
});

it('never serializes the encryption key', function () {
    $project = Project::factory()->create();

    expect($project->toArray())->not->toHaveKey('encryption_key')
        ->and(json_encode($project))->not->toContain($project->encryption_key);
});

it('regenerating the token keeps memories readable', function () {
    $project = Project::factory()->create();
    $memory = Memory::factory()->for($project)->create(['title' => 'Toujours lisible']);

    $project->regenerateToken();

    expect($memory->fresh()->title)->toBe('Toujours lisible');
});

it('deletes projects and memories when the user is deleted', function () {
    $user = User::factory()->create();
    $project = Project::factory()->for($user)->create();
    Memory::factory()->for($project)->count(3)->create();

    $user->delete();

    expect(Project::query()->count())->toBe(0)
        ->and(Memory::query()->count())->toBe(0);
});

it('only lets the owner view, update and delete a project', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $project = Project::factory()->for($owner)->create();

    foreach (['view', 'update', 'delete'] as $ability) {
        expect(Gate::forUser($owner)->allows($ability, $project))->toBeTrue()
            ->and(Gate::forUser($stranger)->allows($ability, $project))->toBeFalse();
    }
});
