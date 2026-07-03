<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Encryption\Encrypter;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'repo_url',
    ];

    protected $hidden = [
        'encryption_key',
    ];

    private ?Encrypter $memoryEncrypter = null;

    protected function casts(): array
    {
        return [
            'encryption_key' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            $project->token ??= static::generateToken();
            $project->encryption_key ??= base64_encode(random_bytes(32));
        });
    }

    public static function generateToken(): string
    {
        return 'prj_'.bin2hex(random_bytes(16));
    }

    /**
     * The encrypter for this project's memories — every project has its own
     * 256-bit data key, itself sealed with the instance APP_KEY (envelope
     * encryption), so no two projects share an encryption key.
     */
    public function encrypter(): Encrypter
    {
        return $this->memoryEncrypter ??= new Encrypter(
            base64_decode($this->encryption_key),
            'aes-256-gcm',
        );
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Memory, $this>
     */
    public function memories(): HasMany
    {
        return $this->hasMany(Memory::class);
    }

    public function mcpUrl(): string
    {
        return route('mcp.endpoint', ['token' => $this->token]);
    }

    /**
     * The ready-to-paste .mcp.json snippet for this project.
     */
    public function mcpConfig(): string
    {
        return json_encode([
            'mcpServers' => [
                'mnemo' => [
                    'type' => 'http',
                    'url' => $this->mcpUrl(),
                ],
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function regenerateToken(): void
    {
        $this->forceFill(['token' => static::generateToken()])->save();
    }
}
