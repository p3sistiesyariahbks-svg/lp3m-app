<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

final class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Document::factory()
            ->count(12)
            ->create();

        Document::factory()
            ->count(12)
            ->published()
            ->create();

        Document::factory()
            ->count(12)
            ->scheduled()
            ->create();
    }
}
