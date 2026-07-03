<?php

use App\Enums\MemoryType;
use App\Mcp\Servers\MnemoServer;
use App\Mcp\Tools\GetContext;
use App\Mcp\Tools\ListMemories;
use App\Mcp\Tools\SaveMemory;
use App\Mcp\Tools\SearchMemory;
use App\Mcp\Tools\UpdateMemory;
use App\Models\Memory;
use App\Models\Project;

beforeEach(function () {
    $this->project = Project::factory()->create();

    app()->instance(Project::class, $this->project);
});

it('rejects more than ten tags', function () {
    MnemoServer::tool(SaveMemory::class, [
        'type' => 'fact',
        'title' => 'Trop de tags',
        'content' => 'Onze tags.',
        'tags' => array_map(fn (int $i) => "tag$i", range(1, 11)),
    ])->assertHasErrors();

    expect($this->project->memories()->count())->toBe(0);
});

it('rejects a title longer than 255 characters', function () {
    MnemoServer::tool(SaveMemory::class, [
        'type' => 'fact',
        'title' => str_repeat('a', 256),
        'content' => 'Titre trop long.',
    ])->assertHasErrors();
});

it('respects the search limit', function () {
    Memory::factory()->for($this->project)->count(5)->create([
        'title' => 'Souvenir stripe',
    ]);

    $text = '';
    MnemoServer::tool(SearchMemory::class, ['query' => 'stripe', 'limit' => 2])
        ->assertOk()
        ->assertSee('2 result(s)');
});

it('combines search query and type filter', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create([
        'title' => 'Décision stripe',
    ]);
    Memory::factory()->for($this->project)->type(MemoryType::Todo)->create([
        'title' => 'Todo stripe',
    ]);

    MnemoServer::tool(SearchMemory::class, ['query' => 'stripe', 'type' => 'todo'])
        ->assertOk()
        ->assertSee('Todo stripe')
        ->assertDontSee('Décision stripe');
});

it('respects the list limit', function () {
    Memory::factory()->for($this->project)->count(4)->create();

    MnemoServer::tool(ListMemories::class, ['limit' => 3])
        ->assertOk()
        ->assertSee('3 memorie(s)');
});

it('updates only the provided fields', function () {
    $memory = Memory::factory()->for($this->project)->create([
        'title' => 'Titre stable',
        'content' => 'Ancien contenu.',
        'tags' => ['garde'],
    ]);

    MnemoServer::tool(UpdateMemory::class, [
        'id' => $memory->id,
        'content' => 'Nouveau contenu.',
    ])->assertOk();

    $memory->refresh();

    expect($memory->title)->toBe('Titre stable')
        ->and($memory->content)->toBe('Nouveau contenu.')
        ->and($memory->tags)->toBe(['garde']);
});

it('groups the context sections in a stable type order', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Todo)->create(['title' => 'Un todo']);
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create(['title' => 'Une décision']);

    MnemoServer::tool(GetContext::class, [])->assertOk();

    $text = $this->postJson("/mcp/{$this->project->token}", [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'tools/call',
        'params' => ['name' => 'get_context', 'arguments' => (object) []],
    ], ['Accept' => 'application/json, text/event-stream'])->json('result.content.0.text');

    expect(strpos($text, 'Décisions'))->toBeLessThan(strpos($text, 'TODO'));
});
