<?php

namespace App\Mcp\Tools;

use App\Enums\MemoryType;
use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use App\Models\Memory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('search_memory')]
#[Description('Full-text search in this project\'s memory (titles, contents and tags). Use it before re-asking the user something they may have already explained.')]
class SearchMemory extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:255'],
            'type' => ['sometimes', 'nullable', Rule::enum(MemoryType::class)],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $memories = $this->project()->memories()
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->latest('updated_at')
            ->get()
            ->filter(fn (Memory $memory) => $memory->matches($validated['query']))
            ->take($validated['limit'] ?? 10);

        if ($memories->isEmpty()) {
            return Response::text("No memory matches \"{$validated['query']}\" in this project.");
        }

        return Response::text(
            "{$memories->count()} result(s) for \"{$validated['query']}\":\n\n".
            $memories->map(fn ($memory) => $this->formatMemory($memory))->implode("\n\n")
        );
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->description('Search terms, matched against titles, contents and tags.')
                ->required(),
            'type' => $schema->string()
                ->enum(MemoryType::values())
                ->description('Optionally restrict to one memory type.'),
            'limit' => $schema->integer()
                ->description('Max results to return (default 10, max 50).'),
        ];
    }
}
