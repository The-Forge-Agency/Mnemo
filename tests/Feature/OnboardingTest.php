<?php

use App\Livewire\Onboarding;
use App\Models\User;
use Livewire\Livewire;

it('renders the onboarding page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('onboarding'))
        ->assertOk()
        ->assertSee('Branche ton premier cerveau');
});

it('creates a project and reveals its MCP config', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Onboarding::class)
        ->set('name', 'Sprint Factory')
        ->set('repoUrl', 'github.com/tfa/sprint-factory')
        ->call('createProject')
        ->assertHasNoErrors()
        ->assertSee('mcpServers')
        ->assertSee('ouvrir mon dashboard');

    $project = $user->projects()->sole();

    expect($project->name)->toBe('Sprint Factory')
        ->and($project->repo_url)->toBe('github.com/tfa/sprint-factory')
        ->and($project->token)->toStartWith('prj_');
});

it('requires a project name', function () {
    Livewire::actingAs(User::factory()->create())
        ->test(Onboarding::class)
        ->set('name', '')
        ->call('createProject')
        ->assertHasErrors(['name' => 'required']);
});

it('redirects users straight to onboarding when they have no project', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('onboarding'));
});
