@props(['project'])

@php
    $mcpUrl = $project->mcpUrl();
    $claudeCodeConfig = $project->mcpConfig();
    $cursorConfig = json_encode(['mcpServers' => ['mnemo' => ['url' => $mcpUrl]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $claudeCli = 'claude mcp add --transport http mnemo '.$mcpUrl;
@endphp

<div x-data="{ tab: 'claude-code', copied: false, copy(text) { navigator.clipboard.writeText(text); this.copied = true; setTimeout(() => this.copied = false, 2000) } }" class="text-left">

    {{-- Onglets clients --}}
    <div class="mb-2.5 flex flex-wrap gap-1.5" role="tablist">
        @foreach (['claude-code' => 'Claude Code', 'cursor' => 'Cursor', 'claude-desktop' => 'Claude Desktop', 'other' => 'Autre agent'] as $key => $label)
            <button type="button" role="tab" @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'border-accent/25 bg-accent/10 font-medium text-accent' : 'border-line bg-bg text-ink-alt hover:text-ink'"
                class="rounded-full border px-3 py-1.5 text-[12px] transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Claude Code --}}
    <div x-show="tab === 'claude-code'">
        <div class="relative">
            <button type="button" @click="copy(@js($claudeCodeConfig))"
                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="!copied" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
            <pre class="overflow-x-auto rounded-xl bg-ink p-4 font-mono text-[12.5px] leading-[1.8] text-code-ink"><span class="text-ink-alt">// .mcp.json — à la racine de ton repo</span>
{
  <span class="text-accent-bright">"mcpServers"</span>: {
    <span class="text-accent-bright">"mnemo"</span>: {
      <span class="text-accent-bright">"type"</span>: <span class="text-type-convention">"http"</span>,
      <span class="text-accent-bright">"url"</span>: <span class="text-type-convention">"{{ $mcpUrl }}"</span>
    }
  }
}</pre>
        </div>
        <div class="mt-2.5 flex items-center gap-2.5 rounded-[10px] bg-bg-alt px-3.5 py-3 text-[12.5px] text-ink-alt">
            <x-icon name="info" class="size-4 shrink-0 text-accent" />
            <span>Ou en une commande : <code class="rounded bg-bg px-1.5 py-0.5 font-mono text-[11.5px]">{{ $claudeCli }}</code></span>
        </div>
    </div>

    {{-- Cursor --}}
    <div x-show="tab === 'cursor'" x-cloak>
        <div class="relative">
            <button type="button" @click="copy(@js($cursorConfig))"
                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="!copied" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
            <pre class="overflow-x-auto rounded-xl bg-ink p-4 font-mono text-[12.5px] leading-[1.8] text-code-ink"><span class="text-ink-alt">// .cursor/mcp.json — dans ton repo (ou ~/.cursor/mcp.json en global)</span>
{
  <span class="text-accent-bright">"mcpServers"</span>: {
    <span class="text-accent-bright">"mnemo"</span>: {
      <span class="text-accent-bright">"url"</span>: <span class="text-type-convention">"{{ $mcpUrl }}"</span>
    }
  }
}</pre>
        </div>
        <div class="mt-2.5 flex items-center gap-2.5 rounded-[10px] bg-bg-alt px-3.5 py-3 text-[12.5px] text-ink-alt">
            <x-icon name="info" class="size-4 shrink-0 text-accent" />
            Puis Cursor Settings → MCP → active « mnemo ». Les tools apparaissent dans le chat Agent.
        </div>
    </div>

    {{-- Claude Desktop --}}
    <div x-show="tab === 'claude-desktop'" x-cloak>
        <ol class="space-y-2 rounded-xl border border-line bg-bg p-4 text-[13px] leading-relaxed text-ink">
            <li><span class="font-semibold text-accent">1.</span> Ouvre <span class="font-semibold">Paramètres → Connecteurs</span> (section Développeur).</li>
            <li><span class="font-semibold text-accent">2.</span> Clique <span class="font-semibold">« Ajouter un connecteur personnalisé »</span>.</li>
            <li><span class="font-semibold text-accent">3.</span> Nom : <code class="rounded bg-bg-alt px-1.5 py-0.5 font-mono text-xs">mnemo</code> · URL :</li>
        </ol>
        <div class="relative mt-2.5">
            <button type="button" @click="copy(@js($mcpUrl))"
                class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="!copied" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
            <pre class="overflow-x-auto rounded-xl bg-ink p-4 pr-24 font-mono text-[12.5px] leading-[1.8] text-code-ink">{{ $mcpUrl }}</pre>
        </div>
    </div>

    {{-- Autre agent MCP --}}
    <div x-show="tab === 'other'" x-cloak>
        <div class="relative">
            <button type="button" @click="copy(@js($mcpUrl))"
                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="!copied" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
            <pre class="overflow-x-auto rounded-xl bg-ink p-4 font-mono text-[12.5px] leading-[1.8] text-code-ink"><span class="text-ink-alt">// Tout client MCP compatible HTTP (transport streamable)</span>
<span class="text-ink-alt">// Transport : http · Auth : token inclus dans l'URL</span>
{{ $mcpUrl }}</pre>
        </div>
        <div class="mt-2.5 flex items-center gap-2.5 rounded-[10px] bg-bg-alt px-3.5 py-3 text-[12.5px] text-ink-alt">
            <x-icon name="info" class="size-4 shrink-0 text-accent" />
            Windsurf, Zed, VS Code (Copilot MCP), agents custom (SDK MCP)… tout ce qui parle MCP HTTP marche : donne juste cette URL, rien d'autre à configurer.
        </div>
    </div>
</div>
