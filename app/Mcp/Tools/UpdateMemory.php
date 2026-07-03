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

#[Name('update_memory')]
#[Description('Update an existing memory of this project (title, content, type and/or tags). Use it when something you saved turns out to be wrong or outdated. Get the id from get_context, list_memories or search_memory.')]
class UpdateMemory extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'type' => ['sometimes', Rule::enum(MemoryType::class)],
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string', 'max:20000'],
            'tags' => ['sometimes', 'array', 'max:10'],
            'tags.*' => ['string', 'max:50'],
        ]);

        $memory = $this->project()->memories()->find($validated['id']);

        if ($memory === null) {
            return Response::error("No memory with id {$validated['id']} in this project.");
        }

        $memory->fill(collect($validated)->only(['type', 'title', 'content'])->all());

        if (array_key_exists('tags', $validated)) {
            $memory->tags = Memory::normalizeTags($validated['tags']);
        }

        $memory->save();

        return Response::text("Memory updated.\n\n".$this->formatMemory($memory));
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->description('Id of the memory to update.')
                ->required(),
            'type' => $schema->string()
                ->enum(MemoryType::values())
                ->description('New type, if it changes.'),
            'title' => $schema->string()
                ->max(255)
                ->description('New title, if it changes.'),
            'content' => $schema->string()
                ->description('New Markdown content, if it changes. Replaces the previous content entirely.'),
            'tags' => $schema->array()
                ->items($schema->string())
                ->description('New full tag list, if it changes. Replaces the previous tags entirely.'),
        ];
    }
}
