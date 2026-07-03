<?php

namespace App\Mcp\Prompts;

use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('remember')]
#[Description('Save a fact in this project\'s brain, properly typed, tagged and deduplicated.')]
class Remember extends Prompt
{
    use InteractsWithProjectMemory;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $request->validate([
            'fact' => ['required', 'string', 'max:5000'],
        ], [
            'fact.required' => 'Tell me what to remember, e.g. /remember we use Payment Intents, not Checkout.',
        ]);

        $fact = $request->string('fact');

        return Response::text(<<<MD
        Save this in the project memory: "{$fact}"

        1. First `search_memory` for it — if an equivalent memory exists, `update_memory` it instead of duplicating.
        2. Pick the right type (decision / convention / preference / todo / reference / fact), write it atomically with the WHY, and tag it.
        3. Confirm what you saved (or updated) in one line.
        MD);
    }

    /**
     * Get the prompt's arguments.
     *
     * @return array<int, Argument>
     */
    public function arguments(): array
    {
        return [
            new Argument(
                name: 'fact',
                description: 'The fact, decision, convention, preference or TODO to remember.',
                required: true,
            ),
        ];
    }
}
