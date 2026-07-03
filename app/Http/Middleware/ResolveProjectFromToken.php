<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveProjectFromToken
{
    /**
     * Resolve the project matching the MCP URL token and bind it
     * into the container so MCP tools can pull it back out.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $project = Project::query()
            ->where('token', $request->route('token'))
            ->first();

        abort_unless($project !== null, 404, 'Unknown project token.');

        app()->instance(Project::class, $project);

        return $next($request);
    }
}
