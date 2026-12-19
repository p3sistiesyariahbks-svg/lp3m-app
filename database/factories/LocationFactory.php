<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\RegionLevel;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
final class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'level' => fake()->randomElement(RegionLevel::class),
            'content' => fake()
                ->filamentRichContent()
                ->heading()
                ->paragraphs(
                    count: 3,
                    links: true,
                    bold: true,
                    italic: true,
                )
                ->bulletList()
                ->toHtml(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}
