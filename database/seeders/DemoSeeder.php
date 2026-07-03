<?php

namespace Database\Seeders;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Seed a demo user with projects and memories mirroring the mockups.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Noé',
            'email' => 'noe@example.com',
            'github_id' => 9999999,
            'github_username' => 'noe',
        ]);

        $sprintFactory = Project::factory()->for($user)->create([
            'name' => 'Sprint Factory',
            'repo_url' => 'github.com/tfa/sprint-factory',
        ]);

        $sprintFactory->memories()->createMany([
            [
                'type' => MemoryType::Decision,
                'title' => 'Paiements via Stripe Payment Intents',
                'content' => "On utilise les `Payment Intents` et non Checkout, pour garder la main sur l'UI de paiement. Test mode jusqu'au lancement. Le `customer_id` Stripe est stocké sur le user.",
                'tags' => ['stripe', 'paiement', 'archi'],
                'source' => MemorySource::Ai,
            ],
            [
                'type' => MemoryType::Convention,
                'title' => 'Nommage : composants Livewire en PascalCase',
                'content' => 'Composants Livewire en `PascalCase`, vues Blade en `kebab-case`. Validation via Form Requests. Jamais de `dd()` en prod.',
                'tags' => ['laravel', 'style'],
                'source' => MemorySource::Ai,
            ],
            [
                'type' => MemoryType::Preference,
                'title' => "Toujours proposer les diffs avant d'écrire",
                'content' => 'Noé préfère voir un plan / diff avant toute modif de fichier. Pas de refacto non demandé. Réponses concises, en français.',
                'tags' => ['workflow', 'préférence'],
                'source' => MemorySource::Human,
            ],
            [
                'type' => MemoryType::Todo,
                'title' => 'Ajouter la recherche sémantique en V2',
                'content' => "Le full-text SQL suffit au MVP. Prévoir `pgvector` + embeddings quand la mémoire d'un projet dépasse ~200 souvenirs.",
                'tags' => ['v2', 'recherche'],
                'source' => MemorySource::Ai,
            ],
            [
                'type' => MemoryType::Reference,
                'title' => 'Doc Laravel MCP',
                'content' => 'Le package officiel : https://laravel.com/docs/mcp — transport HTTP streamable, tools, tests.',
                'tags' => ['mcp', 'doc'],
                'source' => MemorySource::Ai,
            ],
            [
                'type' => MemoryType::Fact,
                'title' => 'La cible : devs multi-machines avec assistant IA',
                'content' => 'Solo devs, freelances et petites équipes qui bossent avec Claude Code / Cursor sur plusieurs projets et plusieurs machines.',
                'tags' => ['produit'],
                'source' => MemorySource::Ai,
            ],
        ]);

        Project::factory()->for($user)->create(['name' => 'mnemo-app', 'repo_url' => 'github.com/tfa/mnemo'])
            ->memories()->createMany(
                collect(range(1, 3))->map(fn (int $i) => [
                    'type' => MemoryType::cases()[$i],
                    'title' => "Souvenir de démo $i",
                    'content' => 'Un souvenir de démonstration pour remplir la sidebar.',
                    'tags' => ['démo'],
                    'source' => MemorySource::Ai,
                ])->all(),
            );

        Project::factory()->for($user)->create(['name' => 'photoforge-ios', 'repo_url' => null]);
    }
}
