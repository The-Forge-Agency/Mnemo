<?php

use App\Models\Project;

use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->project = Project::factory()->create(['name' => 'Sprint Factory']);
});

/**
 * @return array<string, mixed>
 */
function mcpCall(string $token, string $method, array $params = [], int $id = 1): array
{
    return postJson("/mcp/{$token}", [
        'jsonrpc' => '2.0',
        'id' => $id,
        'method' => $method,
        'params' => (object) $params,
    ], [
        'Accept' => 'application/json, text/event-stream',
    ])->assertOk()->json();
}

/**
 * @return array<string, mixed>
 */
function mcpToolCall(string $token, string $tool, array $arguments = [], int $id = 1): array
{
    return mcpCall($token, 'tools/call', ['name' => $tool, 'arguments' => (object) $arguments], $id);
}

it('answers the initialize handshake with server info and instructions', function () {
    $response = mcpCall($this->project->token, 'initialize', [
        'protocolVersion' => '2025-06-18',
        'capabilities' => (object) [],
        'clientInfo' => ['name' => 'pest', 'version' => '1.0'],
    ]);

    expect($response['result']['serverInfo']['name'])->toBe('Mnemo')
        ->and($response['result']['instructions'])->toContain('Save signal, not noise');
});

it('lists exactly the six memory tools', function () {
    $response = mcpCall($this->project->token, 'tools/list');

    $names = array_column($response['result']['tools'], 'name');

    expect($names)->toEqualCanonicalizing([
        'get_context', 'save_memory', 'search_memory', 'list_memories', 'update_memory', 'delete_memory',
    ]);
});

it('runs the full memory lifecycle over HTTP', function () {
    $token = $this->project->token;

    // save
    $saved = mcpToolCall($token, 'save_memory', [
        'type' => 'decision',
        'title' => 'Stripe Payment Intents',
        'content' => 'Pas de Checkout, on garde la main sur l\'UI.',
        'tags' => ['stripe'],
    ]);
    expect($saved['result']['isError'])->toBeFalse();

    preg_match('/\[id:(\d+)\]/', $saved['result']['content'][0]['text'], $matches);
    $memoryId = (int) $matches[1];

    // list + search
    expect(mcpToolCall($token, 'list_memories')['result']['content'][0]['text'])
        ->toContain('Stripe Payment Intents');
    expect(mcpToolCall($token, 'search_memory', ['query' => 'checkout'])['result']['content'][0]['text'])
        ->toContain('Stripe Payment Intents');

    // update
    $updated = mcpToolCall($token, 'update_memory', ['id' => $memoryId, 'title' => 'Stripe : Payment Intents only']);
    expect($updated['result']['isError'])->toBeFalse();

    // context reflects the update
    expect(mcpToolCall($token, 'get_context')['result']['content'][0]['text'])
        ->toContain('Stripe : Payment Intents only')
        ->toContain('Repo: '.$this->project->repo_url);

    // delete, brain is empty again
    expect(mcpToolCall($token, 'delete_memory', ['id' => $memoryId])['result']['isError'])->toBeFalse();
    expect(mcpToolCall($token, 'get_context')['result']['content'][0]['text'])
        ->toContain('empty for now');
});

it('returns a tool error over HTTP when validation fails', function () {
    $response = mcpToolCall($this->project->token, 'save_memory', [
        'type' => 'decision',
        // title manquant
        'content' => 'Sans titre.',
    ]);

    expect($response['result']['isError'])->toBeTrue()
        ->and($this->project->memories()->count())->toBe(0);
});

it('rejects non-POST verbs on the MCP endpoint', function () {
    $this->get("/mcp/{$this->project->token}")->assertStatus(405);
    $this->delete("/mcp/{$this->project->token}")->assertStatus(405);
});

it('keeps two projects fully isolated over HTTP', function () {
    $other = Project::factory()->create();

    mcpToolCall($this->project->token, 'save_memory', [
        'type' => 'fact',
        'title' => 'Fait du projet A',
        'content' => 'Réservé au projet A.',
    ]);

    expect(mcpToolCall($other->token, 'get_context')['result']['content'][0]['text'])
        ->toContain('empty for now')
        ->not->toContain('Fait du projet A');
});
