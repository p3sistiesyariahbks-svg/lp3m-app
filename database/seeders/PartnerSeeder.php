<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

final class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Partner::factory()
            ->count(10)
            ->create();

        Partner::factory()
            ->count(10)
            ->published()
            ->create();

        Partner::factory()
            ->count(10)
            ->scheduled()
            ->create();
    }
}
