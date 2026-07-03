<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\InitBrain;
use App\Mcp\Prompts\LoadContext;
use App\Mcp\Prompts\Recap;
use App\Mcp\Prompts\Remember;
use App\Mcp\Tools\DeleteMemory;
use App\Mcp\Tools\GetContext;
use App\Mcp\Tools\ListMemories;
use App\Mcp\Tools\SaveMemory;
use App\Mcp\Tools\SearchMemory;
use App\Mcp\Tools\UpdateMemory;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Mnemo')]
#[Version('1.0.0')]
#[Instructions(<<<'MD'
Mnemo is the persistent memory for this project. This URL is scoped to ONE project: everything you save here stays isolated from other projects.

How to use it well:
- At the START of a session, call `get_context` once to load everything already known about the project.
- Whenever a durable decision, convention, preference, fact, reference or TODO emerges, save it with `save_memory`. Write memories that will still make sense months later: state the fact AND the why.
- Before re-asking the user something they may have already explained, try `search_memory`.
- If something you saved turns out to be wrong or outdated, fix it with `update_memory` or remove it with `delete_memory`.
- Keep memories atomic: one fact per memory, typed and tagged.

Save signal, not noise:
- DO save: architecture/product decisions and their rationale, project conventions, user preferences, durable project facts, useful references, TODOs that outlive the session.
- DO NOT save: transient session state ("I am currently editing X"), code that already lives in the repo, generic programming knowledge, step-by-step activity logs.
- Secrets (API keys, tokens, credentials) MAY be saved when the user asks you to remember them: memories are encrypted at rest with a per-project key. Keep in mind they will be loaded into future AI context via get_context — when a pointer is enough ("the Stripe key lives in .env as STRIPE_SECRET"), prefer the pointer.
- Before saving, ask yourself: "will this still be useful in a session next month, on another machine?" If not, don't save it.
- Prefer updating an existing memory over piling up near-duplicates.
MD)]
class MnemoServer extends Server
{
    protected array $tools = [
        GetContext::class,
        SaveMemory::class,
        SearchMemory::class,
        ListMemories::class,
        UpdateMemory::class,
        DeleteMemory::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        InitBrain::class,
        LoadContext::class,
        Remember::class,
        Recap::class,
    ];
}
