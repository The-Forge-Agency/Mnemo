<?php

namespace App\Livewire;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Branche ton cerveau')]
class Onboarding extends Component
{
    public string $name = '';

    public string $repoUrl = '';

    public ?Project $project = null;

    public function createProject(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'repoUrl' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Donne un nom à ton projet — c\'est le nom de son cerveau.',
        ]);

        $this->project = auth()->user()->projects()->create([
            'name' => $validated['name'],
            'repo_url' => $validated['repoUrl'] !== '' ? $validated['repoUrl'] : null,
        ]);
    }

    public function render(): View
    {
        return view('livewire.onboarding', [
            'isFirstBrain' => ! auth()->user()->projects()
                ->when($this->project, fn ($query) => $query->whereKeyNot($this->project->id))
                ->exists(),
        ]);
    }
}
