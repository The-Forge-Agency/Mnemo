<?php

namespace App\Mcp\Tools;

use App\Enums\MemoryType;
use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('list_memories')]
#[Description('List this project\'s memories, most recently updated first. Optionally filter by type or tag.')]
class ListMemories extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'type' => ['sometimes', 'nullable', Rule::enum(MemoryType::class)],
            'tag' => ['sometimes', 'nullable', 'string', 'max:50'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $tag = isset($validated['tag']) && $validated['tag'] !== null
            ? mb_strtolower(ltrim(trim($validated['tag']), '#'))
            : null;

        $memories = $this->project()->memories()
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($tag, fn ($query, $tag) => $query->whereJsonContains('tags', $tag))
            ->latest('updated_at')
            ->limit($validated['limit'] ?? 20)
            ->get();

        if ($memories->isEmpty()) {
            return Response::text('This project has no memory matching these filters yet. Save what you learn with save_memory.');
        }

        return Response::text(
            "{$memories->count()} memorie(s):\n\n".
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
            'type' => $schema->string()
                ->enum(MemoryType::values())
                ->description('Optionally restrict to one memory type.'),
            'tag' => $schema->string()
                ->description('Optionally restrict to one tag (without the #).'),
            'limit' => $schema->integer()
                ->description('Max results to return (default 20, max 100).'),
        ];
    }
}
