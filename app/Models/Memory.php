<?php

namespace App\Models;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use Database\Factories\MemoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Memory extends Model
{
    /** @use HasFactory<MemoryFactory> */
    use HasFactory;

    protected $fillable = [
        'project_id',
        'type',
        'title',
        'content',
        'tags',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'type' => MemoryType::class,
            'source' => MemorySource::class,
            'tags' => 'array',
            'title' => 'encrypted',
            'content' => 'encrypted',
        ];
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Full-text match on title, content and tags. Runs in PHP because title
     * and content are encrypted at rest — a memory set is always scoped to
     * one project, so the filtered collection stays small.
     */
    public function matches(string $term): bool
    {
        $needle = mb_strtolower(trim($term));

        if ($needle === '') {
            return true;
        }

        return str_contains(mb_strtolower($this->title), $needle)
            || str_contains(mb_strtolower($this->content), $needle)
            || collect($this->tags ?? [])->contains(fn (string $tag) => str_contains($tag, $needle));
    }

    /**
     * Normalize a raw tag list: trim, strip leading '#', lowercase, dedupe.
     *
     * @param  array<int, mixed>|null  $tags
     * @return list<string>
     */
    public static function normalizeTags(?array $tags): array
    {
        return collect($tags ?? [])
            ->filter(fn ($tag) => is_string($tag))
            ->map(fn (string $tag) => Str::of($tag)->trim()->ltrim('#')->lower()->toString())
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function contentHtml(): string
    {
        return Str::markdown($this->content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
