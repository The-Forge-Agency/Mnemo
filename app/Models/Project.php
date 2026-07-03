<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'repo_url',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            $project->token ??= static::generateToken();
        });
    }

    public static function generateToken(): string
    {
        return 'prj_'.bin2hex(random_bytes(16));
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
