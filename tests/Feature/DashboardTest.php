<?php

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use App\Livewire\Dashboard;
use App\Models\Memory;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->project = Project::factory()->for($this->user)->create(['name' => 'Sprint Factory']);
});

it('shows the project dashboard with its memories', function () {
    Memory::factory()->for($this->project)->create(['title' => 'Paiements via Stripe Payment Intents']);

    $this->actingAs($this->user)
        ->get(route('projects.show', $this->project))
        ->assertOk()
        ->assertSee('Sprint Factory')
        ->assertSee('Paiements via Stripe Payment Intents')
        ->assertSee('Brancher mon IA');
});

it('blocks access to another user\'s project', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('projects.show', $this->project))
        ->assertForbidden();
});

it('shows a fun empty state on a fresh brain', function () {
    $this->actingAs($this->user)
        ->get(route('projects.show', $this->project))
        ->assertOk()
        ->assertSee('Ce cerveau est tout neuf')
        ->assertSee($this->project->token);
});

it('searches memories full-text', function () {
    Memory::factory()->for($this->project)->create(['title' => 'Paiements Stripe', 'content' => 'Payment Intents.']);
    Memory::factory()->for($this->project)->create(['title' => 'Nommage Livewire', 'content' => 'PascalCase.']);

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->set('search', 'stripe')
        ->assertSee('Paiements Stripe')
        ->assertDontSee('Nommage Livewire');
});

it('filters by type and tag', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create(['title' => 'Décision Stripe', 'tags' => ['stripe']]);
    Memory::factory()->for($this->project)->type(MemoryType::Todo)->create(['title' => 'Todo pgvector', 'tags' => ['v2']]);

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('filterType', 'decision')
        ->assertSee('Décision Stripe')
        ->assertDontSee('Todo pgvector')
        ->call('filterType', 'decision') // toggle off
        ->assertSee('Todo pgvector')
        ->call('filterTag', 'v2')
        ->assertSee('Todo pgvector')
        ->assertDontSee('Décision Stripe');
});

it('creates a memory by hand, tagged as human', function () {
    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('openCreateForm')
        ->set('memoryType', 'preference')
        ->set('memoryTitle', 'Toujours proposer les diffs')
        ->set('memoryContent', 'Pas de refacto non demandé.')
        ->set('memoryTags', 'workflow, Préférence')
        ->call('saveMemory')
        ->assertHasNoErrors()
        ->assertSet('showMemoryForm', false);

    $memory = $this->project->memories()->sole();

    expect($memory->source)->toBe(MemorySource::Human)
        ->and($memory->type)->toBe(MemoryType::Preference)
        ->and($memory->tags)->toBe(['workflow', 'préférence']);
});

it('edits a memory', function () {
    $memory = Memory::factory()->for($this->project)->create(['title' => 'Ancien titre']);

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('openEditForm', $memory->id)
        ->assertSet('memoryTitle', 'Ancien titre')
        ->set('memoryTitle', 'Titre corrigé')
        ->call('saveMemory')
        ->assertHasNoErrors();

    expect($memory->refresh()->title)->toBe('Titre corrigé');
});

it('deletes a memory', function () {
    $memory = Memory::factory()->for($this->project)->create();

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('deleteMemory', $memory->id);

    expect($this->project->memories()->count())->toBe(0);
});

it('cannot edit a memory from another project', function () {
    $foreign = Memory::factory()->create();

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('openEditForm', $foreign->id);
})->throws(ModelNotFoundException::class);

it('regenerates the MCP token', function () {
    $oldToken = $this->project->token;

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('regenerateToken');

    expect($this->project->refresh()->token)->not->toBe($oldToken)
        ->toStartWith('prj_');
});

it('deletes the project and its memories', function () {
    Memory::factory()->for($this->project)->count(2)->create();

    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('deleteProject')
        ->assertRedirect(route('dashboard'));

    expect(Project::query()->count())->toBe(0)
        ->and(Memory::query()->count())->toBe(0);
});

it('renames the project from the dashboard', function () {
    Livewire::actingAs($this->user)
        ->test(Dashboard::class, ['project' => $this->project])
        ->call('openProjectForm')
        ->assertSet('projectName', 'Sprint Factory')
        ->set('projectName', 'Sprint Factory V2')
        ->set('projectRepoUrl', 'github.com/tfa/v2')
        ->call('saveProject')
        ->assertHasNoErrors();

    $this->project->refresh();

    expect($this->project->name)->toBe('Sprint Factory V2')
        ->and($this->project->repo_url)->toBe('github.com/tfa/v2');
});

it('exports the project memory as markdown', function () {
    Memory::factory()->for($this->project)->type(MemoryType::Decision)->create([
        'title' => 'Stripe Payment Intents',
        'content' => 'Pas de Checkout.',
        'tags' => ['stripe'],
    ]);

    $response = $this->actingAs($this->user)
        ->get(route('projects.export', $this->project))
        ->assertOk()
        ->assertHeader('Content-Disposition', 'attachment; filename="mnemo-sprint-factory.md"');

    expect($response->getContent())
        ->toContain('# Mémoire Mnemo — Sprint Factory')
        ->toContain('## Décisions')
        ->toContain('Stripe Payment Intents')
        ->toContain('#stripe');
});

it('blocks exporting another user\'s project', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('projects.export', $this->project))
        ->assertForbidden();
});

it('renders markdown content safely', function () {
    Memory::factory()->for($this->project)->create([
        'title' => 'Markdown',
        'content' => "Du **gras** et du `code`.\n\n<script>alert('xss')</script>",
    ]);

    $response = $this->actingAs($this->user)
        ->get(route('projects.show', $this->project));

    $response->assertOk()
        ->assertSee('<strong>gras</strong>', escape: false)
        ->assertDontSee('<script>alert', escape: false);
});
