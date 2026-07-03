<?php

namespace Database\Factories;

use App\Enums\MemorySource;
use App\Enums\MemoryType;
use App\Models\Memory;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Memory>
 */
class MemoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'type' => fake()->randomElement(MemoryType::cases()),
            'title' => rtrim(fake()->sentence(5), '.'),
            'content' => fake()->paragraph(),
            'tags' => fake()->words(2),
            'source' => MemorySource::Ai,
        ];
    }

    public function human(): static
    {
        return $this->state(['source' => MemorySource::Human]);
    }

    public function type(MemoryType $type): static
    {
        return $this->state(['type' => $type]);
    }
}
