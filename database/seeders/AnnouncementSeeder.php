<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

final class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Announcement::factory()
            ->count(12)
            ->create();

        Announcement::factory()
            ->count(12)
            ->published()
            ->create();

        Announcement::factory()
            ->count(12)
            ->scheduled()
            ->create();
    }
}
