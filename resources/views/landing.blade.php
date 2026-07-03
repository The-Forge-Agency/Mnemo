<!DOCTYPE html>
<html lang="fr">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen">

    {{-- Nav --}}
    <nav class="mx-auto flex max-w-[1180px] items-center justify-between px-5 py-5 sm:px-10">
        <a href="{{ route('landing') }}" aria-label="Mnemo">
            <x-logo />
        </a>
        <div class="flex items-center gap-4 text-sm text-ink-alt sm:gap-6">
            <a href="#how" class="hidden transition-colors hover:text-ink sm:block">Comment ça marche</a>
            <a href="#self-host" class="hidden transition-colors hover:text-ink sm:block">Self-host</a>
            <a href="{{ route('dashboard') }}" class="hidden transition-colors hover:text-ink sm:block">Dashboard</a>
            <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-full border border-line px-3.5 py-1.5 text-[13px] font-medium text-ink transition hover:bg-bg-alt">
                <x-icon name="github" class="size-4" />
                <span class="hidden min-[420px]:inline">View on GitHub</span>
                <span class="min-[420px]:hidden">GitHub</span>
            </a>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative mx-auto max-w-[800px] px-6 pt-12 pb-8 text-center sm:pt-16">
        <div class="pointer-events-none absolute inset-x-0 -top-24 mx-auto size-[420px] rounded-full bg-accent/10 blur-[110px]" aria-hidden="true"></div>
        <div class="relative">
            <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-accent/22 bg-accent/10 px-3.5 py-1.5 font-mono text-[12px] font-medium text-accent">
                <span class="size-[7px] animate-pulse rounded-full bg-accent"></span>
                serveur MCP · un cerveau par projet
            </div>
            <h1 class="mb-4 font-display text-[40px] leading-[1.08] font-bold tracking-[-1.6px] sm:text-[53px]">
                Ton IA arrête<br>d'<span class="text-accent">oublier</span>.
            </h1>
            <p class="mx-auto max-w-[620px] text-[17px] leading-relaxed text-ink-alt sm:text-lg">
                Mnemo est un serveur <span class="font-semibold text-ink">MCP</span> qui donne une mémoire persistante à ton assistant IA.
                Décisions, conventions, contexte : tout vit dans un cerveau isolé par projet, derrière une URL unique qui se colle dans ton repo.
                <span class="text-ink">Bureau, laptop, Claude Code ou Cursor — même URL = même mémoire.</span>
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ auth()->check() ? route('dashboard') : route('auth.github') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-accent px-6 py-3.5 text-[15px] font-semibold text-bg shadow-soft transition hover:bg-accent/90 active:scale-[.98]">
                    <x-icon name="arrow-right" class="size-[17px]" />
                    Créer mon premier cerveau
                </a>
                <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-bg px-6 py-3.5 text-[15px] font-semibold text-ink transition hover:bg-bg-alt active:scale-[.98]">
                    <x-icon name="github" class="size-[17px] text-ink-alt" />
                    View on GitHub
                </a>
            </div>
            <p class="mt-4 font-mono text-[12px] text-ink-alt">open source · 100% gratuit · self-hostable</p>
        </div>
    </section>

    {{-- Fenêtre démo : .mcp.json + chat --}}
    <section class="mx-auto mt-10 max-w-[1000px] px-4 sm:px-6">
        <div class="overflow-hidden rounded-2xl border border-line bg-bg shadow-window">
            <div class="flex items-center gap-2 border-b border-line bg-bg-alt px-4 py-3">
                <span class="size-[11px] rounded-full bg-type-todo/80"></span>
                <span class="size-[11px] rounded-full bg-type-preference/80"></span>
                <span class="size-[11px] rounded-full bg-type-convention/80"></span>
                <span class="ml-2 truncate font-mono text-[12.5px] text-ink-alt">~/projets/sprint-factory/.mcp.json · Claude Code</span>
            </div>
            <div class="grid min-h-[320px] grid-cols-1 md:grid-cols-2">
                <div class="border-b border-line p-5 font-mono text-[12.5px] leading-[1.85] md:border-r md:border-b-0">
<pre class="whitespace-pre-wrap"><span class="text-ink-alt">// .mcp.json — colle, c'est branché</span>
{
  <span class="text-accent">"mcpServers"</span>: {
    <span class="text-accent">"mnemo"</span>: {
      <span class="text-accent">"type"</span>: <span class="text-type-convention">"http"</span>,
      <span class="text-accent">"url"</span>: <span class="text-type-convention">"{{ config('app.url') }}/mcp/prj_7f3a…c21"</span>
    }
  }
}

<span class="text-ink-alt">// 1 URL = 1 projet = 1 cerveau</span>
<span class="text-ink-alt">// même URL sur tous tes ordis</span></pre>
                </div>
                <div class="flex flex-col gap-4 bg-bg p-5">
                    <div class="text-[13.5px] leading-relaxed">
                        <div class="mb-1.5 font-mono text-[11px] tracking-wide text-ink-alt uppercase">Toi · nouvelle session, autre ordi</div>
                        <div class="rounded-xl border border-line bg-bg px-3.5 py-3">On reprend le paiement Stripe ?</div>
                    </div>
                    <div class="text-[13.5px] leading-relaxed">
                        <div class="mb-1.5 font-mono text-[11px] tracking-wide text-ink-alt uppercase">Claude · via Mnemo</div>
                        <div class="rounded-xl border border-accent/20 bg-accent/6 px-3.5 py-3">
                            D'après la mémoire du projet : vous aviez décidé d'utiliser les <b>Payment Intents</b> (pas Checkout), en <b>test mode</b> jusqu'au lancement, et de stocker le <code class="rounded bg-bg-alt px-1 font-mono text-xs">customer_id</code> côté user. Je repars là-dessus.
                            <div class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-accent/20 bg-accent/10 px-2.5 py-1 font-mono text-[11px] text-accent">
                                <span class="size-1.5 rounded-full bg-accent"></span>
                                décision · stripe · récupéré
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Comment ça marche : 3 étapes --}}
    <section id="how" class="mx-auto mt-16 max-w-[980px] scroll-mt-8 px-4 sm:mt-20 sm:px-6">
        <h2 class="mb-7 text-center font-display text-[13px] font-medium tracking-[2px] text-ink-alt uppercase">
            Branché en 30 secondes
        </h2>
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
            @foreach ([
                ['num' => '1', 'title' => 'Connecte-toi avec GitHub', 'text' => 'Un clic, pas de formulaire. Crée un projet, il reçoit son URL MCP privée.'],
                ['num' => '2', 'title' => 'Colle la config dans ton repo', 'text' => 'Un .mcp.json à la racine (ou une commande claude mcp add). Le repo porte la config : chaque machine qui le clone est branchée.'],
                ['num' => '3', 'title' => 'Parle à ton IA, normalement', 'text' => 'Elle charge le contexte en début de session et sauvegarde ce qui compte. Toi, tu relis et tu corriges dans le dashboard.'],
            ] as $step)
                <div class="rounded-2xl border border-line bg-bg p-6 transition-shadow hover:shadow-soft">
                    <div class="mb-3.5 flex size-9 items-center justify-center rounded-full bg-accent/12 font-display text-[15px] font-semibold text-accent">{{ $step['num'] }}</div>
                    <h3 class="mb-1.5 font-display text-[15px] font-semibold">{{ $step['title'] }}</h3>
                    <p class="text-[13px] leading-normal text-ink-alt">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-5 flex flex-wrap items-center justify-center gap-1.5">
            <span class="mr-1 font-mono text-[11px] text-ink-alt uppercase">6 tools exposés à l'IA :</span>
            @foreach (['get_context', 'save_memory', 'search_memory', 'list_memories', 'update_memory', 'delete_memory'] as $tool)
                <span class="rounded-full bg-bg-alt px-2.5 py-1 font-mono text-[11px] text-ink-alt">{{ $tool }}</span>
            @endforeach
        </div>
    </section>

    {{-- Features --}}
    <section class="mx-auto mt-16 max-w-[980px] px-4 sm:mt-20 sm:px-6">
        <h2 class="mb-7 text-center font-display text-[13px] font-medium tracking-[2px] text-ink-alt uppercase">
            Une vraie mémoire, que tu gardes sous contrôle
        </h2>
        <div class="grid grid-cols-1 gap-3.5 min-[480px]:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'graph', 'title' => 'Un cerveau par projet', 'text' => 'Mémoire isolée par repo git, chiffrée au repos avec une clé par projet. Zéro fuite d\'un projet à l\'autre.'],
                ['icon' => 'lines', 'title' => 'L\'IA gère seule', 'text' => 'save, search, get_context… l\'IA écrit et retrouve la mémoire via MCP. Du signal, pas du bruit.'],
                ['icon' => 'board', 'title' => 'Dashboard de contrôle', 'text' => 'Relis, édite, tague, supprime. Tu décides ce que l\'IA retient.'],
                ['icon' => 'arrow-right', 'title' => 'Accessible partout', 'text' => 'Même URL sur tous tes ordis. Tu changes de machine, tout suit.'],
            ] as $feature)
                <div class="rounded-2xl border border-line bg-bg p-6 transition-shadow hover:shadow-soft">
                    <div class="mb-3.5 flex size-10 items-center justify-center rounded-[11px] bg-accent/10">
                        <x-icon :name="$feature['icon']" class="size-5 text-accent" />
                    </div>
                    <h3 class="mb-1.5 font-display text-[15px] font-semibold">{{ $feature['title'] }}</h3>
                    <p class="text-[13px] leading-normal text-ink-alt">{{ $feature['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Hébergé ou self-hosted --}}
    <section id="self-host" class="mx-auto mt-16 max-w-[980px] scroll-mt-8 px-4 sm:mt-20 sm:px-6">
        <h2 class="mb-7 text-center font-display text-[13px] font-medium tracking-[2px] text-ink-alt uppercase">
            Ton serveur ou le nôtre — même code
        </h2>
        <div class="grid grid-cols-1 gap-3.5 md:grid-cols-2">
            {{-- Hébergé --}}
            <div class="flex flex-col rounded-2xl border border-accent/25 bg-accent/6 p-7">
                <div class="mb-1 font-mono text-[11px] tracking-wide text-accent uppercase">Hébergé · plug-and-play</div>
                <h3 class="mb-2 font-display text-lg font-semibold">Prêt en 30 secondes</h3>
                <p class="mb-5 text-[13.5px] leading-relaxed text-ink-alt">
                    Login GitHub, un projet, une config à coller. Pas de serveur à gérer, pas de carte bleue — c'est gratuit, point.
                </p>
                <a href="{{ auth()->check() ? route('dashboard') : route('auth.github') }}"
                    class="mt-auto inline-flex items-center justify-center gap-2 self-start rounded-xl bg-accent px-5 py-3 text-[14px] font-semibold text-bg transition hover:bg-accent/90">
                    <x-icon name="arrow-right" class="size-4" />
                    Créer mon premier cerveau
                </a>
            </div>
            {{-- Self-hosted --}}
            <div class="flex flex-col rounded-2xl border border-line bg-bg p-7">
                <div class="mb-1 font-mono text-[11px] tracking-wide text-ink-alt uppercase">Self-hosted · tes données chez toi</div>
                <h3 class="mb-2 font-display text-lg font-semibold">Ta machine, tes règles</h3>
                <p class="mb-4 text-[13.5px] leading-relaxed text-ink-alt">
                    PHP + SQLite, rien d'exotique. Le même code que l'instance hébergée, à auditer ligne par ligne :
                </p>
                <pre class="mb-5 overflow-x-auto rounded-xl bg-ink p-4 font-mono text-[12px] leading-[1.8] text-code-ink"><span class="text-accent-bright">git</span> clone {{ config('mnemo.github_repo_url') }}
<span class="text-accent-bright">composer</span> run setup <span class="text-ink-alt">&& php artisan serve</span></pre>
                <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener"
                    class="mt-auto inline-flex items-center justify-center gap-2 self-start rounded-xl border border-line px-5 py-3 text-[14px] font-semibold text-ink transition hover:bg-bg-alt">
                    <x-icon name="github" class="size-4 text-ink-alt" />
                    View on GitHub
                </a>
            </div>
        </div>
    </section>

    {{-- Open source --}}
    <section class="mx-auto mt-14 max-w-[980px] px-4 sm:px-6">
        <div class="flex flex-col items-center gap-6 rounded-[20px] bg-ink px-8 py-9 text-center sm:flex-row sm:justify-between sm:px-10 sm:text-left">
            <div>
                <h2 class="mb-1.5 font-display text-[22px] font-semibold text-bg">Open source, 100% gratuit.</h2>
                <p class="max-w-[520px] text-sm leading-relaxed text-code-ink/70">
                    Ta mémoire n'a rien à faire derrière un paywall. Le code est public, la stack est banale exprès, et l'instance hébergée vit de dons — pas d'abonnement, pas de tier « Pro », pas de surprise.
                </p>
            </div>
            <div class="flex shrink-0 flex-col gap-2.5 min-[400px]:flex-row">
                <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-bg/25 px-5 py-3 text-[15px] font-semibold text-bg transition hover:bg-bg/10">
                    <x-icon name="github" class="size-[17px]" />
                    Star sur GitHub
                </a>
                <a href="{{ config('mnemo.coffee_url') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-type-preference px-5 py-3 text-[15px] font-semibold text-ink transition hover:bg-type-preference/90">
                    <x-icon name="coffee" class="size-[17px]" />
                    Buy me a coffee
                </a>
            </div>
        </div>
    </section>

    <footer class="flex flex-col items-center gap-2 px-6 pt-14 pb-9 text-center text-[13px] text-ink-alt">
        <div class="flex items-center gap-4">
            <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 transition-colors hover:text-ink">
                <x-icon name="github" class="size-4" /> GitHub
            </a>
            <a href="{{ config('mnemo.coffee_url') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 transition-colors hover:text-ink">
                <x-icon name="coffee" class="size-4" /> Dons
            </a>
        </div>
        <div>Mnemo — ta mémoire, un cerveau par projet, accessible partout. Open source &amp; gratuit.</div>
    </footer>
</body>
</html>
