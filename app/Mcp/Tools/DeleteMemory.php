<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('delete_memory')]
#[Description('Permanently delete a memory from this project\'s brain. Use it for memories that are wrong, duplicated or no longer relevant.')]
class DeleteMemory extends Tool
{
    use InteractsWithProjectMemory;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $memory = $this->project()->memories()->find($validated['id']);

        if ($memory === null) {
            return Response::error("No memory with id {$validated['id']} in this project.");
        }

        $title = $memory->title;

        $memory->delete();

        return Response::text("Memory [id:{$validated['id']}] \"{$title}\" deleted.");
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
                ->description('Id of the memory to delete.')
                ->required(),
        ];
    }
}
