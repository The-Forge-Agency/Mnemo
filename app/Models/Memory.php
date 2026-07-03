<?php

namespace App\Models;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use Database\Factories\MemoryFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    /**
     * Attributes encrypted at rest with the project's own key.
     *
     * @var list<string>
     */
    protected const array ENCRYPTED = ['title', 'content'];

    protected function casts(): array
    {
        return [
            'type' => MemoryType::class,
            'source' => MemorySource::class,
            'tags' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Memory $memory) {
            $memory->decryptAttributes();

            $encrypter = $memory->project->encrypter();

            foreach (self::ENCRYPTED as $key) {
                if (isset($memory->attributes[$key])) {
                    $memory->attributes[$key] = $encrypter->encryptString($memory->attributes[$key]);
                }
            }
        });

        static::saved(function (Memory $memory) {
            $memory->decryptAttributes();
        });
    }

    /**
     * Swap ciphertext back to plaintext in the model's attributes, using the
     * owning project's key. No-op when the attributes are already plaintext.
     */
    public function decryptAttributes(): void
    {
        $decrypted = [];

        foreach (self::ENCRYPTED as $key) {
            $value = $this->attributes[$key] ?? null;

            if (is_string($value) && $this->looksEncrypted($value)) {
                $this->attributes[$key] = $this->project->encrypter()->decryptString($value);
                $decrypted[] = $key;
            }
        }

        if ($decrypted !== []) {
            $this->syncOriginalAttributes($decrypted);
        }
    }

    /**
     * A Laravel encrypter payload is base64-encoded JSON with iv/value/mac
     * keys — plaintext memories can never collide with that shape.
     */
    protected function looksEncrypted(string $value): bool
    {
        $decoded = base64_decode($value, strict: true);

        if ($decoded === false) {
            return false;
        }

        $payload = json_decode($decoded, true);

        return is_array($payload) && isset($payload['iv'], $payload['value'], $payload['mac']);
    }

    protected function title(): Attribute
    {
        return $this->encryptedAtRest('title');
    }

    protected function content(): Attribute
    {
        return $this->encryptedAtRest('content');
    }

    protected function encryptedAtRest(string $key): Attribute
    {
        return Attribute::make(
            get: function () use ($key) {
                $this->decryptAttributes();

                return $this->attributes[$key] ?? null;
            },
            set: function (?string $value) {
                $this->decryptAttributes();

                return $value;
            },
        );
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
