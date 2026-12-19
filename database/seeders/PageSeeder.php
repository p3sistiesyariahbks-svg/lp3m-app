<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

final class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::factory()
            ->count(10)
            ->create();

        Page::factory()
            ->count(10)
            ->published()
            ->create();

        Page::factory()
            ->count(10)
            ->scheduled()
            ->create();
    }
}
