<?php

namespace App\Mcp\Prompts;

use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('recap')]
#[Description('End-of-session recap: save the durable decisions, conventions and facts that emerged in this conversation.')]
class Recap extends Prompt
{
    use InteractsWithProjectMemory;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $project = $this->project();

        return Response::text(<<<MD
        Recap this session into the Mnemo brain of "{$project->name}".

        1. Re-read the conversation and list the DURABLE outcomes: decisions taken (and why), conventions agreed on, user preferences expressed, facts learned, references shared, TODOs left open.
        2. For each one, `search_memory` first: save the new ones with `save_memory`, fix the outdated ones with `update_memory`. Stay atomic — one fact per memory.
        3. Skip session noise: no activity log, nothing that only mattered today.
        4. Finish with the list of memories you saved or updated, so the user can review them in the dashboard.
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
