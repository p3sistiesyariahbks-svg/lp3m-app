<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryPhoto>
 */
final class GalleryPhotoFactory extends Factory
{
    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (GalleryPhoto $photo): void {
            $photo->addMediaFromUrl('https://picsum.photos/200/300')
                ->toMediaCollection('images');
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_id' => Gallery::factory(),
            'alt' => fake()->sentence(3),
            'sort_order' => 0,
        ];
    }
}
