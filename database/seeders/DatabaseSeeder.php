<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            DepartmentSeeder::class,
            TaxonomySeeder::class,
            MenuSeeder::class,
            PageSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            DocumentSeeder::class,
            GallerySeeder::class,
            PartnerSeeder::class,
            PeriodSeeder::class,
            ProgramSeeder::class,
        ]);
    }
}
