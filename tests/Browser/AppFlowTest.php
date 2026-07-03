<?php

use App\Enums\MemoryType;
use App\Models\Memory;
use App\Models\Project;
use App\Models\User;

it('renders the landing page without javascript errors', function () {
    visit('/')
        ->assertSee('Ton IA arrête')
        ->assertSee('Branché en MCP')
        ->assertSee('Open source, 100% gratuit.')
        ->assertNoJavaScriptErrors();
});

it('onboards a user from empty account to a plugged brain', function () {
    $this->actingAs(User::factory()->create());

    visit('/app') // sans projet → onboarding
        ->assertPathIs('/onboarding')
        ->assertSee('Branche ton premier cerveau')
        ->fill('name', 'Sprint Factory')
        ->fill('repoUrl', 'github.com/tfa/sprint-factory')
        ->click('Créer le cerveau')
        ->assertSee('mcpServers')
        ->assertSee('/mcp/prj_')
        ->click('a[href*="/app/projects/"]')
        ->assertSee('Ce cerveau est tout neuf')
        ->assertNoJavaScriptErrors();
});

it('searches, filters and creates memories from the dashboard', function () {
    $user = User::factory()->create();
    $project = Project::factory()->for($user)->create(['name' => 'Sprint Factory']);
    Memory::factory()->for($project)->type(MemoryType::Decision)->create(['title' => 'Décision Stripe', 'content' => 'Payment Intents.']);
    Memory::factory()->for($project)->type(MemoryType::Todo)->create(['title' => 'Todo pgvector', 'content' => 'Recherche sémantique V2.']);

    $this->actingAs($user);

    $page = visit('/app/projects/'.$project->id);

    // filtre par type
    $page->assertSee('Décision Stripe')
        ->assertSee('Todo pgvector')
        ->click('Décisions')
        ->assertDontSee('Todo pgvector')
        ->click('Tout')
        ->assertSee('Todo pgvector');

    // recherche plein texte
    $page->fill('#memory-search', 'pgvector')
        ->assertDontSee('Décision Stripe')
        ->fill('#memory-search', '');

    // création manuelle via le modal
    $page->click('Nouveau souvenir')
        ->fill('memoryTitle', 'Convention Pint')
        ->fill('memoryContent', 'Toujours lancer pint avant de commit.')
        ->fill('memoryTags', 'style, ci')
        ->click('Créer le souvenir')
        ->assertSee('Convention Pint')
        ->assertSee('#style')
        ->assertNoJavaScriptErrors();

    expect($project->memories()->count())->toBe(3);
});

it('keeps the dashboard usable on a 375px mobile screen', function () {
    $user = User::factory()->create();
    $project = Project::factory()->for($user)->create(['name' => 'Sprint Factory']);
    Memory::factory()->for($project)->create(['title' => 'Souvenir mobile']);

    $this->actingAs($user);

    visit('/app/projects/'.$project->id)
        ->resize(375, 812)
        ->assertSee('Souvenir mobile')
        ->assertNoJavaScriptErrors();
});
