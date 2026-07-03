<?php

namespace App\Mcp\Prompts;

use App\Mcp\Tools\Concerns\InteractsWithProjectMemory;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('init')]
#[Description('Bootstrap this project\'s brain: explore the codebase and seed the memory with the stack, conventions and architecture decisions.')]
class InitBrain extends Prompt
{
    use InteractsWithProjectMemory;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $project = $this->project();

        return Response::text(<<<MD
        Bootstrap the Mnemo brain of the project "{$project->name}".

        1. Call `get_context` first to see what is already known — never duplicate it.
        2. Explore the codebase: README, dependency manifests (composer.json, package.json…), config files, directory structure, existing convention files (CLAUDE.md, CONTRIBUTING, .editorconfig, lint configs).
        3. Save 5 to 15 ATOMIC memories with `save_memory` — one fact each, typed and tagged:
           - `fact`: the stack and versions, how to run/test/deploy the project, the product's purpose and target users.
           - `convention`: naming, formatting, testing and workflow rules you can infer or that are written down.
           - `decision`: architecture choices AND their rationale when discoverable (commit messages, comments, docs).
           - `reference`: important URLs (docs, dashboards, tickets) found in the repo.
        4. Skip noise: no code dumps, nothing trivially re-derivable by listing files, no generic knowledge.
        5. Finish with a short summary of what you saved, so the user can review it in the dashboard.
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
