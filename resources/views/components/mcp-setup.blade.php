@props(['project'])

@php
    $mcpUrl = $project->mcpUrl();
    $claudeCodeConfig = $project->mcpConfig();
    $cursorConfig = json_encode(['mcpServers' => ['mnemo' => ['url' => $mcpUrl]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $claudeCli = 'claude mcp add --transport http mnemo '.$mcpUrl;
@endphp

<div x-data="{ tab: 'claude-code', copied: null, copy(text, key) { navigator.clipboard.writeText(text); this.copied = key; setTimeout(() => this.copied = null, 2000) } }" class="text-left">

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
        {{-- La commande, mise en avant --}}
        <div class="flex items-center gap-2 rounded-xl border border-accent/30 bg-ink py-2 pr-2 pl-4">
            <pre class="min-w-0 flex-1 overflow-x-auto py-1.5 font-mono text-[12.5px] leading-normal whitespace-nowrap text-code-ink"><span class="text-accent-bright">claude</span> mcp add --transport http mnemo {{ $mcpUrl }}</pre>
            <button type="button" @click="copy(@js($claudeCli), 'cli')"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-accent px-3 py-2 text-[11.5px] font-semibold text-bg transition hover:bg-accent/85">
                <span x-show="copied !== 'cli'" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied === 'cli'" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copiée !</span>
            </button>
        </div>
        <p class="mt-1.5 mb-2.5 text-[11.5px] text-ink-alt">Une commande dans ton terminal, c'est branché. Ou en version fichier, versionnée avec le repo :</p>

        {{-- Le .mcp.json, en option --}}
        <div class="relative">
            <button type="button" @click="copy(@js($claudeCodeConfig), 'json')"
                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="copied !== 'json'" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied === 'json'" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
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
    </div>

    {{-- Cursor --}}
    <div x-show="tab === 'cursor'" x-cloak>
        <div class="relative">
            <button type="button" @click="copy(@js($cursorConfig), 'cursor')"
                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="copied !== 'cursor'" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied === 'cursor'" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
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
        <div class="mt-2.5 flex items-center gap-2 rounded-xl bg-ink py-2 pr-2 pl-4">
            <pre class="min-w-0 flex-1 overflow-x-auto py-1.5 font-mono text-[12.5px] leading-normal whitespace-nowrap text-code-ink">{{ $mcpUrl }}</pre>
            <button type="button" @click="copy(@js($mcpUrl), 'desktop')"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-3 py-2 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="copied !== 'desktop'" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied === 'desktop'" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
        </div>
    </div>

    {{-- Autre agent MCP --}}
    <div x-show="tab === 'other'" x-cloak>
        <div class="flex items-center gap-2 rounded-xl bg-ink py-2 pr-2 pl-4">
            <pre class="min-w-0 flex-1 overflow-x-auto py-1.5 font-mono text-[12.5px] leading-normal whitespace-nowrap text-code-ink">{{ $mcpUrl }}</pre>
            <button type="button" @click="copy(@js($mcpUrl), 'other')"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-3 py-2 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                <span x-show="copied !== 'other'" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                <span x-show="copied === 'other'" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
            </button>
        </div>
        <p class="mt-1.5 text-[11.5px] text-ink-alt">Transport : HTTP streamable · Auth : le token est inclus dans l'URL.</p>
        <div class="mt-2.5 flex items-center gap-2.5 rounded-[10px] bg-bg-alt px-3.5 py-3 text-[12.5px] text-ink-alt">
            <x-icon name="info" class="size-4 shrink-0 text-accent" />
            Windsurf, Zed, VS Code (Copilot MCP), agents custom (SDK MCP)… tout ce qui parle MCP HTTP marche : donne juste cette URL, rien d'autre à configurer.
        </div>
    </div>
</div>
