<?php

namespace Database\Factories;

use App\Enums\TaxonomyType;
use App\Models\Taxonomy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Taxonomy>
 */
class TaxonomyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'slug' => function (array $attributes): string {
                return Str::slug($attributes['name']);
            },
            'description' => fake()->sentence(),
            'type' => fake()->randomElement(TaxonomyType::class),
        ];
    }

    /**
     * Indicate that the taxonomy is news.
     */
    public function news(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TaxonomyType::News,
        ]);
    }

    /**
     * Indicate that the taxonomy is documents.
     */
    public function documents(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TaxonomyType::Documents,
        ]);
    }

    /**
     * Indicate that the taxonomy is gallery.
     */
    public function gallery(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TaxonomyType::Gallery,
        ]);
    }
}
