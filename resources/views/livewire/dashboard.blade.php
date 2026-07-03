<div x-data="{ sidebarOpen: false, mcpModal: false }" class="min-h-screen lg:grid lg:grid-cols-[250px_1fr]">

    {{-- Backdrop mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-ink/40 lg:hidden" x-transition.opacity></div>

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col border-r border-line bg-bg p-4 transition-transform duration-200 ease-out lg:static lg:z-auto lg:w-auto lg:translate-x-0"
        :class="sidebarOpen && 'translate-x-0'">
        <div class="flex items-center justify-between px-2 pb-5">
            <a href="{{ route('landing') }}" wire:navigate aria-label="Accueil Mnemo">
                <x-logo compact />
            </a>
            <button type="button" class="text-ink-alt lg:hidden" @click="sidebarOpen = false" aria-label="Fermer le menu">
                <x-icon name="x" class="size-5" />
            </button>
        </div>

        <div class="px-2 pt-3 pb-2 font-mono text-[10.5px] tracking-[0.6px] text-ink-alt uppercase">Mes cerveaux</div>
        <nav class="flex flex-col gap-0.5 overflow-y-auto">
            @foreach ($projects as $item)
                <a href="{{ route('projects.show', $item) }}" wire:navigate
                    class="flex items-center gap-2.5 rounded-[10px] px-2.5 py-2 text-sm transition-colors {{ $item->is($project) ? 'bg-accent/10 font-medium text-accent' : 'text-ink hover:bg-bg-alt' }}">
                    <span class="size-2 shrink-0 rounded-[2px] {{ $item->is($project) ? 'bg-accent' : 'bg-ink-alt/50' }}"></span>
                    <span class="truncate">{{ $item->name }}</span>
                    <span class="ml-auto font-mono text-[11px] text-ink-alt">{{ $item->memories_count }}</span>
                </a>
            @endforeach
        </nav>

        <a href="{{ route('onboarding') }}" wire:navigate
            class="mt-2 flex items-center gap-2 rounded-[10px] border border-dashed border-line px-2.5 py-2 text-[13px] text-ink-alt transition-colors hover:border-accent/40 hover:text-accent">
            <x-icon name="plus" class="size-4" />
            Nouveau projet
        </a>

        <div class="mt-auto flex items-center gap-2.5 border-t border-line px-2 pt-3">
            @if (auth()->user()->avatar_url)
                <img src="{{ auth()->user()->avatar_url }}" alt="" class="size-7 rounded-full">
            @else
                <span class="size-7 rounded-full bg-linear-135 from-accent to-accent-bright"></span>
            @endif
            <div class="min-w-0 text-[13px]">
                <span class="block truncate">{{ auth()->user()->github_username ?? auth()->user()->name }}</span>
                <small class="block text-[11px] text-ink-alt">GitHub · gratuit</small>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button type="submit" class="flex items-center p-1.5 text-ink-alt transition-colors hover:text-ink" title="Se déconnecter" aria-label="Se déconnecter">
                    <x-icon name="logout" class="size-4" />
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <main class="min-w-0 overflow-auto p-4 sm:p-6 lg:px-8">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 items-start gap-2.5">
                <button type="button" class="mt-1 text-ink-alt lg:hidden" @click="sidebarOpen = true" aria-label="Ouvrir le menu">
                    <x-icon name="menu" class="size-5" />
                </button>
                <div class="min-w-0">
                    <h1 class="flex items-center gap-2.5 font-display text-xl font-semibold sm:text-2xl">
                        <span class="size-2.5 shrink-0 rounded-[3px] bg-accent"></span>
                        <span class="truncate">{{ $project->name }}</span>
                    </h1>
                    <div class="mt-1 truncate font-mono text-xs text-ink-alt">
                        {{ $project->repo_url ? $project->repo_url.' · ' : '' }}{{ $totalCount }} {{ Str::plural('souvenir', $totalCount) }}
                    </div>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <button type="button" @click="mcpModal = true"
                    class="inline-flex items-center gap-2 rounded-[10px] bg-ink px-3.5 py-2.5 text-[13px] font-semibold text-bg transition hover:bg-ink/85">
                    <x-icon name="copy" class="size-[15px]" /><span class="hidden sm:inline">Brancher mon IA</span><span class="sm:hidden">Config</span>
                </button>

                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                        class="flex items-center rounded-[10px] border border-line bg-bg p-2.5 text-ink-alt transition hover:text-ink" aria-label="Options du projet">
                        <x-icon name="dots" class="size-[15px]" />
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false" x-transition.origin.top.right
                        class="absolute right-0 z-20 mt-1.5 w-56 rounded-xl border border-line bg-bg p-1.5 shadow-soft">
                        <button type="button" @click="open = false" wire:click="openProjectForm"
                            class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] text-ink transition-colors hover:bg-bg-alt">
                            <x-icon name="edit" class="size-4 text-ink-alt" />
                            Renommer le projet
                        </button>
                        <a href="{{ route('projects.export', $project) }}" @click="open = false"
                            class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] text-ink transition-colors hover:bg-bg-alt">
                            <x-icon name="board" class="size-4 text-ink-alt" />
                            Exporter la mémoire (.md)
                        </a>
                        <button type="button" @click="open = false" wire:click="regenerateToken"
                            wire:confirm="Régénérer le token ? L'ancienne URL MCP arrêtera de fonctionner, il faudra recoller la config dans tes repos."
                            class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] text-ink transition-colors hover:bg-bg-alt">
                            <x-icon name="refresh" class="size-4 text-ink-alt" />
                            Régénérer le token
                        </button>
                        <button type="button" @click="open = false" wire:click="deleteProject"
                            wire:confirm="Supprimer « {{ $project->name }} » et tous ses souvenirs ? C'est définitif."
                            class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] text-type-todo transition-colors hover:bg-type-todo/10">
                            <x-icon name="trash" class="size-4" />
                            Supprimer le projet
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if ($totalCount > 0)
            {{-- Recherche + filtres --}}
            <div class="mt-5 mb-4 flex flex-wrap items-center gap-2.5">
                <label class="flex min-w-full flex-1 items-center gap-2 rounded-[10px] border border-line bg-bg px-3 py-2.5 transition focus-within:border-accent sm:min-w-64">
                    <x-icon name="search" class="size-4 shrink-0 text-ink-alt" />
                    <input type="search" id="memory-search" wire:model.live.debounce.300ms="search" placeholder="Rechercher dans la mémoire du projet…"
                        class="w-full bg-transparent text-sm text-ink outline-none placeholder:text-ink-alt/70">
                </label>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" wire:click="$set('type', '')"
                        class="rounded-full border px-3 py-1.5 text-[12.5px] transition {{ $type === '' ? 'border-accent/25 bg-accent/10 font-medium text-accent' : 'border-line bg-bg text-ink-alt hover:text-ink' }}">
                        Tout
                    </button>
                    @foreach (\App\Enums\MemoryType::cases() as $memoryTypeCase)
                        <button type="button" wire:click="filterType('{{ $memoryTypeCase->value }}')"
                            class="rounded-full border px-3 py-1.5 text-[12.5px] transition {{ $type === $memoryTypeCase->value ? 'border-accent/25 bg-accent/10 font-medium text-accent' : 'border-line bg-bg text-ink-alt hover:text-ink' }}">
                            {{ $memoryTypeCase->pluralLabel() }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Filtre tag actif --}}
            @if ($tag !== '')
                <div class="mb-3 flex items-center gap-2 text-[13px] text-ink-alt">
                    Filtré par tag
                    <button type="button" wire:click="$set('tag', '')"
                        class="inline-flex items-center gap-1.5 rounded-full border border-accent/25 bg-accent/10 px-2.5 py-1 font-mono text-[11.5px] text-accent transition hover:bg-accent/15">
                        #{{ $tag }}
                        <x-icon name="x" class="size-3" />
                    </button>
                </div>
            @endif

            {{-- Bouton nouveau souvenir --}}
            <div class="mb-4">
                <button type="button" wire:click="openCreateForm"
                    class="inline-flex items-center gap-2 rounded-xl border border-dashed border-line px-4 py-2.5 text-[13px] font-medium text-ink-alt transition hover:border-accent/40 hover:text-accent">
                    <x-icon name="plus" class="size-4" />
                    Nouveau souvenir
                </button>
            </div>

            {{-- Cartes souvenirs --}}
            @forelse ($memories as $memory)
                <article class="mb-3 rounded-[14px] border border-line bg-bg p-4 transition-shadow hover:shadow-soft sm:px-[18px]" wire:key="memory-{{ $memory->id }}">
                    <div class="mb-2 flex flex-wrap items-center gap-x-2.5 gap-y-1.5">
                        <span class="rounded-md px-2 py-0.5 font-mono text-[10.5px] tracking-[0.4px] uppercase {{ $memory->type->badgeClasses() }}">
                            {{ $memory->type->label() }}
                        </span>
                        <h2 class="font-display text-[15px] font-semibold">{{ $memory->title }}</h2>
                        <span class="ml-auto flex items-center gap-1.5 font-mono text-[11px] text-ink-alt">
                            <span class="size-1.5 rounded-full {{ $memory->source === \App\Enums\MemorySource::Ai ? 'bg-accent' : 'bg-type-preference' }}"></span>
                            {{ $memory->source->label() }}
                        </span>
                    </div>

                    <div class="memory-content">{!! $memory->contentHtml() !!}</div>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        @foreach ($memory->tags ?? [] as $memoryTag)
                            <button type="button" wire:click="filterTag('{{ $memoryTag }}')"
                                class="rounded-full bg-bg-alt px-2.5 py-0.5 font-mono text-[11px] text-ink-alt transition hover:bg-accent/10 hover:text-accent">
                                #{{ $memoryTag }}
                            </button>
                        @endforeach
                        <span class="ml-1 font-mono text-[11px] text-ink-alt" title="{{ $memory->created_at->format('d/m/Y H:i') }}">
                            {{ $memory->created_at->diffForHumans(short: true) }}
                        </span>
                        <span class="ml-auto flex gap-1">
                            <button type="button" wire:click="openEditForm({{ $memory->id }})"
                                class="rounded-md p-1.5 text-ink-alt transition hover:bg-bg-alt hover:text-ink" title="Éditer" aria-label="Éditer le souvenir">
                                <x-icon name="edit" class="size-[15px]" />
                            </button>
                            <button type="button" wire:click="deleteMemory({{ $memory->id }})"
                                wire:confirm="Supprimer « {{ $memory->title }} » ? Ton IA l'oubliera pour de bon."
                                class="rounded-md p-1.5 text-ink-alt transition hover:bg-type-todo/10 hover:text-type-todo" title="Supprimer" aria-label="Supprimer le souvenir">
                                <x-icon name="trash" class="size-[15px]" />
                            </button>
                        </span>
                    </div>
                </article>
            @empty
                {{-- État vide : filtres sans résultat --}}
                <div class="rounded-2xl border border-line bg-bg px-6 py-14 text-center">
                    <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-2xl bg-accent/10">
                        <x-icon name="search" class="size-6 text-accent" />
                    </div>
                    <h2 class="mb-1 font-display text-[17px] font-semibold">Aucun souvenir ne matche</h2>
                    <p class="mx-auto mb-5 max-w-sm text-sm text-ink-alt">
                        Même la meilleure mémoire a ses limites. Essaie d'autres mots-clés, ou enlève les filtres.
                    </p>
                    <button type="button" wire:click="$set('search', ''); $set('type', ''); $set('tag', '')"
                        class="inline-flex items-center gap-2 rounded-xl border border-line px-4 py-2.5 text-[13px] font-semibold text-ink transition hover:bg-bg-alt">
                        Réinitialiser les filtres
                    </button>
                </div>
            @endforelse
        @else
            {{-- État vide : cerveau tout neuf --}}
            <div class="mt-6 rounded-2xl border border-line bg-bg px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-accent/10">
                    <x-icon name="brain" class="size-7 text-accent" />
                </div>
                <h2 class="mb-1.5 font-display text-lg font-semibold">Ce cerveau est tout neuf</h2>
                <p class="mx-auto mb-6 max-w-md text-sm leading-relaxed text-ink-alt">
                    Branche le MCP dans ton éditeur et parle à ton IA : ses souvenirs apparaîtront ici.
                    Colle ça dans le <code class="rounded bg-bg-alt px-1.5 py-0.5 font-mono text-xs">.mcp.json</code> à la racine de ton repo.
                </p>

                <div class="mx-auto max-w-lg">
                    <x-mcp-setup :project="$project" />
                </div>

                <div class="mt-6 text-sm text-ink-alt">
                    Ou commence à la main :
                    <button type="button" wire:click="openCreateForm" class="font-semibold text-accent transition hover:text-accent/80">
                        créer un premier souvenir
                    </button>
                </div>
            </div>
        @endif

        {{-- Modal « Brancher mon IA » : instructions par client --}}
        <div x-show="mcpModal" x-cloak class="fixed inset-0 z-50 flex items-end justify-center sm:items-center" @keydown.escape.window="mcpModal = false">
            <div class="absolute inset-0 bg-ink/40" @click="mcpModal = false"></div>
            <div class="relative max-h-[92dvh] w-full max-w-xl overflow-y-auto rounded-t-[20px] border border-line bg-bg p-6 shadow-window sm:m-4 sm:rounded-[20px]">
                <div class="mb-1 flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold">Brancher ton IA</h2>
                    <button type="button" @click="mcpModal = false" class="p-1 text-ink-alt transition hover:text-ink" aria-label="Fermer">
                        <x-icon name="x" class="size-5" />
                    </button>
                </div>
                <p class="mb-4 text-[13px] text-ink-alt">Choisis ton client — la même URL partout = la même mémoire.</p>
                <x-mcp-setup :project="$project" />
            </div>
        </div>

        {{-- Modal renommage du projet --}}
        @if ($showProjectForm)
            <div class="fixed inset-0 z-50 flex items-end justify-center sm:items-center" @keydown.escape.window="$wire.showProjectForm = false">
                <div class="absolute inset-0 bg-ink/40" wire:click="$set('showProjectForm', false)"></div>
                <form wire:submit="saveProject"
                    class="relative w-full max-w-md rounded-t-[20px] border border-line bg-bg p-6 shadow-window sm:m-4 sm:rounded-[20px]">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="font-display text-lg font-semibold">Renommer le projet</h2>
                        <button type="button" wire:click="$set('showProjectForm', false)" class="p-1 text-ink-alt transition hover:text-ink" aria-label="Fermer">
                            <x-icon name="x" class="size-5" />
                        </button>
                    </div>
                    <div class="mb-4">
                        <label for="projectName" class="mb-1.5 block text-xs font-medium text-ink-alt">Nom du projet</label>
                        <input id="projectName" type="text" wire:model="projectName"
                            class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 text-sm text-ink transition outline-none focus:border-accent">
                        @error('projectName')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <label for="projectRepoUrl" class="mb-1.5 block text-xs font-medium text-ink-alt">Repo git (optionnel)</label>
                        <input id="projectRepoUrl" type="text" wire:model="projectRepoUrl"
                            class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 font-mono text-[13px] text-ink transition outline-none focus:border-accent">
                        @error('projectRepoUrl')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end gap-2.5">
                        <button type="button" wire:click="$set('showProjectForm', false)"
                            class="rounded-xl border border-line px-4 py-2.5 text-[13px] font-semibold text-ink transition hover:bg-bg-alt">
                            Annuler
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-accent px-5 py-2.5 text-[13px] font-semibold text-bg transition hover:bg-accent/90">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Modal création / édition --}}
        @if ($showMemoryForm)
            <div class="fixed inset-0 z-50 flex items-end justify-center sm:items-center" @keydown.escape.window="$wire.showMemoryForm = false">
                <div class="absolute inset-0 bg-ink/40" wire:click="$set('showMemoryForm', false)"></div>
                <form wire:submit="saveMemory"
                    class="relative max-h-[92dvh] w-full max-w-xl overflow-y-auto rounded-t-[20px] border border-line bg-bg p-6 shadow-window sm:m-4 sm:rounded-[20px]">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="font-display text-lg font-semibold">
                            {{ $editingId ? 'Éditer le souvenir' : 'Nouveau souvenir' }}
                        </h2>
                        <button type="button" wire:click="$set('showMemoryForm', false)" class="p-1 text-ink-alt transition hover:text-ink" aria-label="Fermer">
                            <x-icon name="x" class="size-5" />
                        </button>
                    </div>

                    <div class="mb-4">
                        <span class="mb-1.5 block text-xs font-medium text-ink-alt">Type</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (\App\Enums\MemoryType::cases() as $memoryTypeCase)
                                <label class="cursor-pointer">
                                    <input type="radio" wire:model="memoryType" value="{{ $memoryTypeCase->value }}" class="peer sr-only">
                                    <span class="inline-block rounded-full border border-line px-3 py-1.5 text-[12.5px] text-ink-alt transition peer-checked:border-accent/25 peer-checked:bg-accent/10 peer-checked:font-medium peer-checked:text-accent">
                                        {{ ucfirst($memoryTypeCase->label()) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('memoryType')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="memoryTitle" class="mb-1.5 block text-xs font-medium text-ink-alt">Titre</label>
                        <input id="memoryTitle" type="text" wire:model="memoryTitle" placeholder="Paiements via Stripe Payment Intents"
                            class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 text-sm text-ink transition outline-none placeholder:text-ink-alt/60 focus:border-accent">
                        @error('memoryTitle')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="memoryContent" class="mb-1.5 block text-xs font-medium text-ink-alt">Contenu <span class="font-normal">(markdown supporté)</span></label>
                        <textarea id="memoryContent" wire:model="memoryContent" rows="6" placeholder="Le fait, et le pourquoi. Écris pour dans six mois."
                            class="w-full resize-y rounded-[10px] border border-line bg-bg px-3.5 py-2.5 font-mono text-[13px] leading-relaxed text-ink transition outline-none placeholder:font-sans placeholder:text-ink-alt/60 focus:border-accent"></textarea>
                        @error('memoryContent')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="memoryTags" class="mb-1.5 block text-xs font-medium text-ink-alt">Tags <span class="font-normal">(séparés par des virgules)</span></label>
                        <input id="memoryTags" type="text" wire:model="memoryTags" placeholder="stripe, paiement, archi"
                            class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 font-mono text-[13px] text-ink transition outline-none placeholder:font-sans placeholder:text-ink-alt/60 focus:border-accent">
                        @error('memoryTags')
                            <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2.5">
                        <button type="button" wire:click="$set('showMemoryForm', false)"
                            class="rounded-xl border border-line px-4 py-2.5 text-[13px] font-semibold text-ink transition hover:bg-bg-alt">
                            Annuler
                        </button>
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-accent px-5 py-2.5 text-[13px] font-semibold text-bg transition hover:bg-accent/90">
                            <span wire:loading.remove wire:target="saveMemory">{{ $editingId ? 'Enregistrer' : 'Créer le souvenir' }}</span>
                            <span wire:loading wire:target="saveMemory">Enregistrement…</span>
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </main>
</div>
