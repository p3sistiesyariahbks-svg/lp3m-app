<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Taxonomy;
use Illuminate\Database\Seeder;

final class TaxonomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Taxonomy::factory()
            ->count(1)
            ->has(
                Taxonomy::factory()
                    ->count(2)
                    ->has(
                        Taxonomy::factory()
                            ->count(2),
                        'children',
                    ),
                'children',
            )
            ->create();

        Taxonomy::factory()
            ->count(1)
            ->documents()
            ->has(
                Taxonomy::factory()
                    ->count(2)
                    ->documents()
                    ->has(
                        Taxonomy::factory()
                            ->count(2)
                            ->documents(),
                        'children',
                    ),
                'children',
            )
            ->create();

        Taxonomy::factory()
            ->count(1)
            ->gallery()
            ->has(
                Taxonomy::factory()
                    ->count(2)
                    ->gallery()
                    ->has(
                        Taxonomy::factory()
                            ->count(2)
                            ->gallery(),
                        'children',
                    ),
                'children',
            )
            ->create();
    }
}
