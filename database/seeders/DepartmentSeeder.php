<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Department;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

final class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::factory()
            ->count(4)
            ->has(
                StudyProgram::factory()
                    ->count(3),
                'studyPrograms',
            )
            ->create();

        Department::factory()
            ->count(1)
            ->inactive()
            ->has(
                StudyProgram::factory()
                    ->count(2)
                    ->inactive(),
                'studyPrograms',
            )
            ->create();
    }
}
