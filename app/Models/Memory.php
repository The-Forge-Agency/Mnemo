<?php

namespace App\Models;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Memory extends Model
{
    /** @use HasFactory<\Database\Factories\MemoryFactory> */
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
     * Full-text-ish search on title, content and tags (SQL LIKE, per MVP brief).
     *
     * @param  Builder<Memory>  $query
     */
    #[\Illuminate\Database\Eloquent\Attributes\Scope]
    protected function search(Builder $query, string $term): void
    {
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], mb_strtolower($term)).'%';

        $query->where(function (Builder $query) use ($like) {
            $query->whereRaw('lower(title) like ?', [$like])
                ->orWhereRaw('lower(content) like ?', [$like])
                ->orWhereRaw('lower(tags) like ?', [$like]);
        });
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
