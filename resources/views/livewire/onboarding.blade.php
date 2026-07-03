<div class="flex min-h-screen items-start justify-center bg-bg-alt px-5 py-12">
    <div class="w-full max-w-[620px]">
        <div class="mb-6 flex justify-center">
            <a href="{{ route('landing') }}" aria-label="Retour à l'accueil">
                <x-logo compact />
            </a>
        </div>

        <div class="rounded-[20px] border border-line bg-bg p-6 shadow-soft sm:p-[34px]">
            <h1 class="mb-1.5 text-center font-display text-[24px] font-bold tracking-[-0.6px] sm:text-[26px]">
                {{ $isFirstBrain ? 'Branche ton premier cerveau' : 'Branche un nouveau cerveau' }}
            </h1>
            <p class="mb-7 text-center text-[14.5px] leading-relaxed text-ink-alt">
                Trois étapes, moins de 30 secondes. Ton IA aura une mémoire pour ce projet, accessible depuis n'importe quel ordi.
            </p>

            {{-- Étape 1 : nommer le projet --}}
            <div class="flex gap-3.5 border-t border-line py-4.5">
                <div class="flex size-[26px] shrink-0 items-center justify-center rounded-full font-display text-[13px] font-semibold {{ $project ? 'bg-accent text-bg' : 'bg-accent/12 text-accent' }}">
                    @if ($project)
                        <x-icon name="check" class="size-3.5" />
                    @else
                        1
                    @endif
                </div>
                <div class="flex-1">
                    <h2 class="mb-1 font-display text-[15px] font-semibold">Nomme ton projet</h2>
                    <p class="text-[13.5px] leading-normal text-ink-alt">Un cerveau = un projet. Relie-le à un repo git si tu veux (optionnel).</p>

                    <form wire:submit="createProject">
                        <div class="mt-3">
                            <label for="name" class="mb-1.5 block text-xs font-medium text-ink-alt">Nom du projet</label>
                            <input id="name" type="text" wire:model="name" @disabled($project !== null) placeholder="Sprint Factory"
                                class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 text-sm text-ink transition outline-none placeholder:text-ink-alt/60 focus:border-accent disabled:bg-bg-alt disabled:text-ink-alt">
                            @error('name')
                                <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mt-3">
                            <label for="repoUrl" class="mb-1.5 block text-xs font-medium text-ink-alt">Repo git (optionnel)</label>
                            <input id="repoUrl" type="text" wire:model="repoUrl" @disabled($project !== null) placeholder="github.com/toi/ton-projet"
                                class="w-full rounded-[10px] border border-line bg-bg px-3.5 py-2.5 font-mono text-[13px] text-ink transition outline-none placeholder:text-ink-alt/60 focus:border-accent disabled:bg-bg-alt disabled:text-ink-alt">
                            @error('repoUrl')
                                <p class="mt-1.5 text-xs text-type-todo">{{ $message }}</p>
                            @enderror
                        </div>

                        @unless ($project)
                            <button type="submit"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-accent px-6 py-3 text-[15px] font-semibold text-bg transition hover:bg-accent/90 active:scale-[.99] sm:w-auto">
                                <span wire:loading.remove wire:target="createProject" class="inline-flex items-center gap-2">
                                    <x-icon name="brain" class="size-[17px]" />
                                    Créer le cerveau
                                </span>
                                <span wire:loading wire:target="createProject">Création…</span>
                            </button>
                        @endunless
                    </form>
                </div>
            </div>

            {{-- Étape 2 : coller la config MCP --}}
            <div class="flex gap-3.5 border-t border-line py-4.5 {{ $project ? '' : 'opacity-45' }}">
                <div class="flex size-[26px] shrink-0 items-center justify-center rounded-full bg-accent/12 font-display text-[13px] font-semibold text-accent">2</div>
                <div class="min-w-0 flex-1">
                    <h2 class="mb-1 font-display text-[15px] font-semibold">
                        Colle ça dans ton <code class="rounded bg-bg-alt px-1.5 py-0.5 font-mono text-xs">.mcp.json</code>
                    </h2>
                    <p class="text-[13.5px] leading-normal text-ink-alt">À la racine de ton repo. Cette URL contient le token du projet — elle est unique et privée.</p>

                    @if ($project)
                        <div class="relative mt-3" x-data="{ copied: false }">
                            <button type="button"
                                @click="navigator.clipboard.writeText(@js($project->mcpConfig())); copied = true; setTimeout(() => copied = false, 2000)"
                                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg border border-bg/16 bg-bg/8 px-2.5 py-1.5 text-[11.5px] font-semibold text-bg transition hover:bg-bg/15">
                                <span x-show="!copied" class="inline-flex items-center gap-1.5"><x-icon name="copy" class="size-[13px]" /> Copier</span>
                                <span x-show="copied" x-cloak class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-[13px]" /> Copié !</span>
                            </button>
                            <pre class="overflow-x-auto rounded-xl bg-ink p-4 font-mono text-[12.5px] leading-[1.8] text-code-ink"><span class="text-ink-alt">// .mcp.json</span>
{
  <span class="text-accent-bright">"mcpServers"</span>: {
    <span class="text-accent-bright">"mnemo"</span>: {
      <span class="text-accent-bright">"type"</span>: <span class="text-type-convention">"http"</span>,
      <span class="text-accent-bright">"url"</span>: <span class="text-type-convention">"{{ $project->mcpUrl() }}"</span>
    }
  }
}</pre>
                        </div>
                        <div class="mt-3.5 flex items-center gap-2.5 rounded-[10px] bg-bg-alt px-3.5 py-3 text-[12.5px] text-ink-alt">
                            <x-icon name="info" class="size-4 shrink-0 text-accent" />
                            Marche pareil avec Claude Desktop et Cursor. La même URL sur tous tes ordis = la même mémoire.
                        </div>
                    @else
                        <div class="mt-3 rounded-xl bg-ink/90 p-4 font-mono text-[12.5px] text-code-ink/50">
                            La config apparaîtra ici avec le token privé du projet, dès l'étape 1 terminée.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Étape 3 : parler à l'IA --}}
            <div class="flex gap-3.5 border-t border-line py-4.5 {{ $project ? '' : 'opacity-45' }}">
                <div class="flex size-[26px] shrink-0 items-center justify-center rounded-full bg-accent/12 font-display text-[13px] font-semibold text-accent">3</div>
                <div class="flex-1">
                    <h2 class="mb-1 font-display text-[15px] font-semibold">Parle à ton IA, normalement</h2>
                    <p class="text-[13.5px] leading-normal text-ink-alt">Elle sauvegarde et retrouve le contexte toute seule. Tu verras les souvenirs apparaître ici, dans ton dashboard.</p>
                </div>
            </div>

            @if ($project)
                <a href="{{ route('projects.show', $project) }}" wire:navigate
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-accent py-3.5 text-[15px] font-semibold text-bg transition hover:bg-accent/90 active:scale-[.99]">
                    <x-icon name="check" class="size-[17px]" />
                    J'ai branché, ouvrir mon dashboard
                </a>
            @endif
        </div>

        <p class="mt-4.5 text-center text-[12.5px] text-ink-alt">
            Open source &amp; gratuit — <span class="text-accent">#09/52</span>{{ $project ? ' · '.$project->name : '' }}. Un souci ? Tout est sur
            <a href="{{ config('mnemo.github_repo_url') }}" target="_blank" rel="noopener" class="text-accent">GitHub</a>.
        </p>
    </div>
</div>
