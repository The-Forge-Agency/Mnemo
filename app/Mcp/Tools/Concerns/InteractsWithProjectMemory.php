<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\Memory;
use App\Models\Project;

trait InteractsWithProjectMemory
{
    /**
     * The project resolved from the MCP endpoint token.
     */
    protected function project(): Project
    {
        return app(Project::class);
    }

    protected function formatMemory(Memory $memory): string
    {
        $tags = collect($memory->tags ?? [])
            ->map(fn (string $tag) => '#'.$tag)
            ->implode(' ');

        $header = sprintf(
            '[id:%d] (%s) %s%s — %s',
            $memory->id,
            $memory->type->value,
            $memory->title,
            $tags !== '' ? ' · '.$tags : '',
            $memory->updated_at->format('Y-m-d'),
        );

        $content = collect(explode("\n", trim($memory->content)))
            ->map(fn (string $line) => '  '.$line)
            ->implode("\n");

        return $header."\n".$content;
    }
}
