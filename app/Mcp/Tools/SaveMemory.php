<?php

namespace App\Mcp\Tools;

use App\Enums\MemorySource;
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

#[Name('save_memory')]
#[Description('Save a new memory in this project\'s brain. Only save SIGNAL that will still matter in future sessions: decisions, conventions, preferences, durable facts, references, TODOs. Do NOT save noise: transient session state, code that already lives in the repo, generic knowledge, step-by-step logs. One atomic fact per memory — include the why, not just the what. Search first to avoid duplicates.')]
class SaveMemory extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'type' => ['required', Rule::enum(MemoryType::class)],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:20000'],
            'tags' => ['sometimes', 'array', 'max:10'],
            'tags.*' => ['string', 'max:50'],
        ]);

        $duplicate = $this->project()->memories()
            ->get()
            ->first(fn (Memory $memory) => mb_strtolower(trim($memory->title)) === mb_strtolower(trim($validated['title'])));

        if ($duplicate !== null) {
            return Response::error(
                "A memory with this title already exists — not saving a duplicate.\n\n"
                .$this->formatMemory($duplicate)
                ."\n\nUse update_memory (id:{$duplicate->id}) to refine it, or pick a distinct title if this is genuinely a different fact."
            );
        }

        $memory = $this->project()->memories()->create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'tags' => Memory::normalizeTags($validated['tags'] ?? []),
            'source' => MemorySource::Ai,
        ]);

        return Response::text("Memory saved.\n\n".$this->formatMemory($memory));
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
                ->description('Kind of memory: decision (architectural/product choice + rationale), convention (code/workflow rule), preference (how the user likes to work), todo (to do later), reference (URL/doc/ticket pointer), fact (durable project fact).')
                ->required(),
            'title' => $schema->string()
                ->max(255)
                ->description('Short, scannable title (one line).')
                ->required(),
            'content' => $schema->string()
                ->description('The memory body, in Markdown. State the fact AND the why. Written to be understood months later.')
                ->required(),
            'tags' => $schema->array()
                ->items($schema->string())
                ->description('Optional lowercase tags for filtering, without the # (e.g. ["stripe", "archi"]).'),
        ];
    }
}
