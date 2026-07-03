<?php

namespace App\Mcp\Tools;

use App\Enums\MemoryType;
use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('get_context')]
#[Description('Fetch the full relevant context of this project in one call: every saved decision, convention, preference, fact, reference and TODO. Call this once at the start of a session, before doing anything else.')]
class GetContext extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $project = $this->project();

        $memories = $project->memories()
            ->latest('updated_at')
            ->get()
            ->groupBy(fn ($memory) => $memory->type->value);

        $header = "# Project memory: {$project->name}\n"
            .($project->repo_url ? "Repo: {$project->repo_url}\n" : '');

        if ($memories->isEmpty()) {
            return Response::text(
                $header."\nThis project's brain is empty for now. As you work, save durable decisions, conventions, preferences, facts, references and TODOs with save_memory — the next session (on any machine) will start with them."
            );
        }

        $sections = collect(MemoryType::cases())
            ->map(function (MemoryType $type) use ($memories) {
                $group = $memories->get($type->value);

                if ($group === null) {
                    return null;
                }

                return "## {$type->pluralLabel()} ({$group->count()})\n\n"
                    .$group->map(fn ($memory) => $this->formatMemory($memory))->implode("\n\n");
            })
            ->filter()
            ->implode("\n\n");

        $total = $project->memories()->count();

        return Response::text(
            $header."Memories: {$total}\n\n".$sections
        );
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
