<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

final class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gallery::factory()
            ->count(12)
            ->has(
                GalleryPhoto::factory()
                    ->count(5),
                'photos'
            )
            ->create();

        Gallery::factory()
            ->count(12)
            ->published()
            ->has(
                GalleryPhoto::factory()
                    ->count(5),
                'photos'
            )
            ->create();

        Gallery::factory()
            ->count(12)
            ->scheduled()
            ->has(
                GalleryPhoto::factory()
                    ->count(5),
                'photos'
            )
            ->create();

        Gallery::factory()
            ->count(12)
            ->video()
            ->create();

        Gallery::factory()
            ->count(12)
            ->video()
            ->published()
            ->create();

        Gallery::factory()
            ->count(12)
            ->video()
            ->scheduled()
            ->create();
    }
}
