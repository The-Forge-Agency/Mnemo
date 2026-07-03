<?php

namespace App\Mcp\Prompts;

use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('load')]
#[Description('Load this project\'s memory into the session: fetch the full context and apply its conventions and preferences.')]
class LoadContext extends Prompt
{
    use InteractsWithProjectMemory;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $project = $this->project();

        return Response::text(<<<MD
        Load the Mnemo memory of the project "{$project->name}".

        1. Call `get_context` now.
        2. Apply everything you learn for the rest of this session: follow the conventions, respect the user preferences, build on past decisions instead of re-deciding.
        3. Reply with a compact digest (max ~8 lines): key decisions, active conventions, user preferences, and open TODOs.
        MD);
    }

    /**
     * Get the prompt's arguments.
     *
     * @return array<int, Argument>
     */
    public function arguments(): array
    {
        return [];
    }
}
