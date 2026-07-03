<?php

namespace App\Livewire;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use App\Models\Memory;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class Dashboard extends Component
{
    public Project $project;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $tag = '';

    public bool $showMemoryForm = false;

    public ?int $editingId = null;

    public string $memoryType = 'fact';

    public string $memoryTitle = '';

    public string $memoryContent = '';

    public string $memoryTags = '';

    public function mount(Project $project): void
    {
        $this->authorize('view', $project);
    }

    public function filterType(string $type): void
    {
        $this->type = $this->type === $type ? '' : $type;
    }

    public function filterTag(string $tag): void
    {
        $this->tag = $this->tag === $tag ? '' : $tag;
    }

    public function openCreateForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->memoryType = MemoryType::Fact->value;
        $this->memoryTitle = '';
        $this->memoryContent = '';
        $this->memoryTags = '';
        $this->showMemoryForm = true;
    }

    public function openEditForm(int $memoryId): void
    {
        $memory = $this->project->memories()->findOrFail($memoryId);

        $this->resetValidation();
        $this->editingId = $memory->id;
        $this->memoryType = $memory->type->value;
        $this->memoryTitle = $memory->title;
        $this->memoryContent = $memory->content;
        $this->memoryTags = implode(', ', $memory->tags ?? []);
        $this->showMemoryForm = true;
    }

    public function saveMemory(): void
    {
        $validated = $this->validate([
            'memoryType' => ['required', Rule::enum(MemoryType::class)],
            'memoryTitle' => ['required', 'string', 'max:255'],
            'memoryContent' => ['required', 'string', 'max:20000'],
            'memoryTags' => ['nullable', 'string', 'max:500'],
        ], [
            'memoryTitle.required' => 'Un souvenir a besoin d\'un titre.',
            'memoryContent.required' => 'Un souvenir vide, ça ne se retient pas.',
        ]);

        $attributes = [
            'type' => $validated['memoryType'],
            'title' => $validated['memoryTitle'],
            'content' => $validated['memoryContent'],
            'tags' => Memory::normalizeTags(explode(',', $validated['memoryTags'] ?? '')),
        ];

        if ($this->editingId !== null) {
            $this->project->memories()->findOrFail($this->editingId)->update($attributes);
        } else {
            $this->project->memories()->create([
                ...$attributes,
                'source' => MemorySource::Human,
            ]);
        }

        $this->showMemoryForm = false;
    }

    public function deleteMemory(int $memoryId): void
    {
        $this->project->memories()->findOrFail($memoryId)->delete();
    }

    public bool $showProjectForm = false;

    public string $projectName = '';

    public string $projectRepoUrl = '';

    public function openProjectForm(): void
    {
        $this->authorize('update', $this->project);

        $this->resetValidation();
        $this->projectName = $this->project->name;
        $this->projectRepoUrl = $this->project->repo_url ?? '';
        $this->showProjectForm = true;
    }

    public function saveProject(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'projectName' => ['required', 'string', 'max:100'],
            'projectRepoUrl' => ['nullable', 'string', 'max:255'],
        ], [
            'projectName.required' => 'Un projet a besoin d\'un nom.',
        ]);

        $this->project->update([
            'name' => $validated['projectName'],
            'repo_url' => $validated['projectRepoUrl'] !== '' ? $validated['projectRepoUrl'] : null,
        ]);

        $this->showProjectForm = false;
    }

    public function regenerateToken(): void
    {
        $this->authorize('update', $this->project);

        $this->project->regenerateToken();
    }

    public function deleteProject(): void
    {
        $this->authorize('delete', $this->project);

        $this->project->delete();

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(): View
    {
        $memories = $this->project->memories()
            ->when($this->type !== '', fn ($query) => $query->where('type', $this->type))
            ->when($this->tag !== '', fn ($query) => $query->whereJsonContains('tags', $this->tag))
            ->latest()
            ->latest('id')
            ->get()
            ->when($this->search !== '', fn ($memories) => $memories
                ->filter(fn (Memory $memory) => $memory->matches($this->search))
                ->values());

        return view('livewire.dashboard', [
            'memories' => $memories,
            'projects' => auth()->user()->projects()->withCount('memories')->latest()->get(),
            'totalCount' => $this->project->memories()->count(),
        ])->title($this->project->name);
    }
}
