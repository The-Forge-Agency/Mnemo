<?php

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use App\Mcp\Servers\MnemoServer;
use App\Mcp\Tools\DeleteMemory;
use App\Mcp\Tools\GetContext;
use App\Mcp\Tools\ListMemories;
use App\Mcp\Tools\SaveMemory;
use App\Mcp\Tools\SearchMemory;
use App\Mcp\Tools\UpdateMemory;
use App\Models\Memory;
use App\Models\Project;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->project = Project::factory()->create(['name' => 'Sprint Factory']);

    app()->instance(Project::class, $this->project);
});

it('saves a memory scoped to the project', function () {
    $response = MnemoServer::tool(SaveMemory::class, [
        'type' => 'decision',
        'title' => 'Stripe via Payment Intents',
        'content' => 'On garde la main sur l\'UI de paiement.',
        'tags' => ['#Stripe', 'archi', 'stripe'],
    ]);

    $response->assertOk()->assertSee('Memory saved');

    $memory = $this->project->memories()->sole();

    expect($memory->type)->toBe(MemoryType::Decision)
        ->and($memory->source)->toBe(MemorySource::Ai)
        ->and($memory->tags)->toBe(['stripe', 'archi']);
});

it('refuses to save a duplicate title and points to update_memory', function () {
    Memory::factory()->for($this->project)->create(['title' => 'Stripe via Payment Intents']);

    MnemoServer::tool(SaveMemory::class, [
        'type' => 'decision',
        'title' => '  stripe via payment intents ',
        'content' => 'Doublon.',
    ])->assertHasErrors()->assertSee('update_memory');

    expect($this->project->memories()->count())->toBe(1);
});

it('encrypts memory titles and contents at rest', function () {
    $memory = Memory::factory()->for($this->project)->create([
        'title' => 'Secret architecture decision',
        'content' => 'Contenu sensible.',
    ]);

    $raw = DB::table('memories')->where('id', $memory->id)->first();

    expect($raw->title)->not->toContain('Secret architecture decision')
        ->and($raw->content)->not->toContain('Contenu sensible')
        ->and($memory->fresh()->title)->toBe('Secret architecture decision');
});

it('encrypts each project\'s memories with its own key, not a shared one', function () {
    $otherProject = Project::factory()->create();

    $mine = Memory::factory()->for($this->project)->create(['title' => 'Même titre', 'content' => 'Même contenu']);
    $theirs = Memory::factory()->for($otherProject)->create(['title' => 'Même titre', 'content' => 'Même contenu']);

    $rawMine = DB::table('memories')->find($mine->id);

    // The other project's key cannot decrypt this project's data
    expect(fn () => $otherProject->encrypter()->decryptString($rawMine->title))
        ->toThrow(DecryptException::class)
        ->and($this->project->encrypter()->decryptString($rawMine->title))->toBe('Même titre')
        ->and($theirs->fresh()->title)->toBe('Même titre');
});

it('seals each project data key with the app key (envelope encryption)', function () {
    $raw = DB::table('projects')->find($this->project->id);

    expect($raw->encryption_key)->not->toBe($this->project->encryption_key)
        ->and(strlen(base64_decode($this->project->encryption_key)))->toBe(32);
});

it('rejects a memory with an unknown type', function () {
    $response = MnemoServer::tool(SaveMemory::class, [
        'type' => 'poem',
        'title' => 'Nope',
        'content' => 'Nope',
    ]);

    $response->assertHasErrors();
});

it('searches memories by text and tags', function () {
    Memory::factory()->for($this->project)->create([
        'title' => 'Paiements Stripe',
        'content' => 'Payment Intents, pas Checkout.',
        'tags' => ['stripe'],
    ]);
    Memory::factory()->for($this->project)->create([
        'title' => 'Convention de nommage',
        'content' => 'PascalCase pour les composants.',
        'tags' => ['style'],
    ]);

    MnemoServer::tool(SearchMemory::class, ['query' => 'stripe'])
        ->assertOk()
        ->assertSee('Paiements Stripe')
        ->assertDontSee('Convention de nommage');

    MnemoServer::tool(SearchMemory::class, ['query' => 'introuvable'])
        ->assertOk()
        ->assertSee('No memory matches');
});

it('does not leak memories from another project', function () {
    Memory::factory()->create([
        'title' => 'Secret d\'un autre projet',
        'content' => 'Contenu confidentiel stripe.',
    ]);

    MnemoServer::tool(SearchMemory::class, ['query' => 'stripe'])
        ->assertOk()
        ->assertDontSee('Secret d\'un autre projet');

    MnemoServer::tool(ListMemories::class, [])
        ->assertOk()
        ->assertSee('no memory matching');
});

it('lists memories filtered by type and tag', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Todo)->create([
        'title' => 'Ajouter pgvector',
        'tags' => ['v2'],
    ]);
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create([
        'title' => 'SQLite en self-host',
        'tags' => ['bdd'],
    ]);

    MnemoServer::tool(ListMemories::class, ['type' => 'todo'])
        ->assertOk()
        ->assertSee('Ajouter pgvector')
        ->assertDontSee('SQLite en self-host');

    MnemoServer::tool(ListMemories::class, ['tag' => '#bdd'])
        ->assertOk()
        ->assertSee('SQLite en self-host')
        ->assertDontSee('Ajouter pgvector');
});

it('updates a memory', function () {
    $memory = Memory::factory()->for($this->project)->create([
        'title' => 'Ancien titre',
        'tags' => ['old'],
    ]);

    MnemoServer::tool(UpdateMemory::class, [
        'id' => $memory->id,
        'title' => 'Nouveau titre',
        'tags' => ['New', 'new'],
    ])->assertOk()->assertSee('Memory updated');

    $memory->refresh();

    expect($memory->title)->toBe('Nouveau titre')
        ->and($memory->tags)->toBe(['new']);
});

it('refuses to update or delete a memory from another project', function () {
    $foreign = Memory::factory()->create();

    MnemoServer::tool(UpdateMemory::class, [
        'id' => $foreign->id,
        'title' => 'Piraté',
    ])->assertHasErrors();

    MnemoServer::tool(DeleteMemory::class, ['id' => $foreign->id])
        ->assertHasErrors();

    expect(Memory::query()->count())->toBe(1)
        ->and($foreign->refresh()->title)->not->toBe('Piraté');
});

it('deletes a memory', function () {
    $memory = Memory::factory()->for($this->project)->create();

    MnemoServer::tool(DeleteMemory::class, ['id' => $memory->id])
        ->assertOk()
        ->assertSee('deleted');

    expect($this->project->memories()->count())->toBe(0);
});

it('returns the full project context grouped by type', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create(['title' => 'Décision A']);
    Memory::factory()->for($this->project)->type(MemoryType::Convention)->create(['title' => 'Convention B']);

    MnemoServer::tool(GetContext::class, [])
        ->assertOk()
        ->assertSee('Project memory: Sprint Factory')
        ->assertSee('Décisions (1)')
        ->assertSee('Décision A')
        ->assertSee('Conventions (1)')
        ->assertSee('Convention B');
});

it('returns a friendly context when the brain is empty', function () {
    MnemoServer::tool(GetContext::class, [])
        ->assertOk()
        ->assertSee('empty for now');
});

it('serves the MCP endpoint over HTTP with a valid token', function () {
    $payload = [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'tools/call',
        'params' => [
            'name' => 'save_memory',
            'arguments' => [
                'type' => 'convention',
                'title' => 'Pint avant chaque commit',
                'content' => 'On lance vendor/bin/pint --dirty.',
            ],
        ],
    ];

    $this->postJson("/mcp/{$this->project->token}", $payload, [
        'Accept' => 'application/json, text/event-stream',
    ])->assertOk();

    expect($this->project->memories()->get()->contains(
        fn (Memory $memory) => $memory->title === 'Pint avant chaque commit'
    ))->toBeTrue();
});

it('rejects the MCP endpoint with an invalid token', function () {
    $this->postJson('/mcp/prj_invalid', [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'tools/list',
    ], [
        'Accept' => 'application/json, text/event-stream',
    ])->assertNotFound();

    expect(Memory::query()->count())->toBe(0);
});
