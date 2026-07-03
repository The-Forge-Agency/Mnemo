<?php

namespace App\Http\Controllers;

use App\Enums\MemoryType;
use App\Models\Memory;
use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ProjectExportController extends Controller
{
    /**
     * Download the full project memory as a portable Markdown file.
     */
    public function __invoke(Project $project): Response
    {
        Gate::authorize('view', $project);

        $memories = $project->memories()
            ->latest('updated_at')
            ->get()
            ->groupBy(fn (Memory $memory) => $memory->type->value);

        $sections = collect(MemoryType::cases())
            ->map(function (MemoryType $type) use ($memories) {
                $group = $memories->get($type->value);

                if ($group === null) {
                    return null;
                }

                return "## {$type->pluralLabel()}\n\n".$group->map(function (Memory $memory) {
                    $tags = collect($memory->tags ?? [])->map(fn (string $tag) => '#'.$tag)->implode(' ');
                    $meta = collect([
                        $memory->source->label(),
                        $memory->updated_at->format('Y-m-d'),
                        $tags !== '' ? $tags : null,
                    ])->filter()->implode(' · ');

                    return "### {$memory->title}\n\n_{$meta}_\n\n{$memory->content}";
                })->implode("\n\n");
            })
            ->filter()
            ->implode("\n\n");

        $markdown = "# Mémoire Mnemo — {$project->name}\n\n"
            .($project->repo_url ? "Repo : {$project->repo_url}\n\n" : '')
            .'Exportée le '.now()->format('Y-m-d H:i')." · {$project->memories()->count()} souvenir(s)\n\n"
            .($sections !== '' ? $sections : '_Ce cerveau est encore vide._')
            ."\n";

        $filename = 'mnemo-'.Str::slug($project->name).'.md';

        return response($markdown, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
