<?php

use App\Mcp\Prompts\InitBrain;
use App\Mcp\Prompts\LoadContext;
use App\Mcp\Prompts\Recap;
use App\Mcp\Prompts\Remember;
use App\Mcp\Servers\MnemoServer;
use App\Models\Project;

beforeEach(function () {
    $this->project = Project::factory()->create(['name' => 'Sprint Factory']);

    app()->instance(Project::class, $this->project);
});

it('exposes the four workflow prompts over HTTP', function () {
    $names = $this->postJson("/mcp/{$this->project->token}", [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'prompts/list',
    ], ['Accept' => 'application/json, text/event-stream'])
        ->assertOk()
        ->json('result.prompts.*.name');

    expect($names)->toEqualCanonicalizing(['init', 'load', 'remember', 'recap']);
});

it('guides the AI to bootstrap the brain with init', function () {
    MnemoServer::prompt(InitBrain::class)
        ->assertOk()
        ->assertSee('Sprint Factory')
        ->assertSee('save_memory')
        ->assertSee('get_context');
});

it('guides the AI to load the context with load', function () {
    MnemoServer::prompt(LoadContext::class)
        ->assertOk()
        ->assertSee('get_context')
        ->assertSee('conventions');
});

it('wraps the given fact in the remember prompt', function () {
    MnemoServer::prompt(Remember::class, ['fact' => 'On utilise pgvector en V2'])
        ->assertOk()
        ->assertSee('On utilise pgvector en V2')
        ->assertSee('search_memory');
});

it('requires a fact for remember', function () {
    MnemoServer::prompt(Remember::class)
        ->assertHasErrors();
});

it('guides the AI to persist session outcomes with recap', function () {
    MnemoServer::prompt(Recap::class)
        ->assertOk()
        ->assertSee('Sprint Factory')
        ->assertSee('update_memory');
});
