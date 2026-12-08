<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\ProgramMember;
use App\Models\ProgramOutput;
use App\Models\ProgramReport;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Program::factory()
            ->count(2)
            ->draft()
            ->for(User::factory(), 'user')
            ->has(
                ProgramMember::factory()
                    ->lecturer(),
                'members',
            )
            ->has(
                ProgramMember::factory()
                    ->count(2)
                    ->student(),
                'members',
            )
            ->has(
                ProgramOutput::factory()
                    ->journal(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->book(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->intellectualProperty(),
                'outputs',
            )
            ->create();

        Program::factory()
            ->count(2)
            ->submitted()
            ->for(User::factory(), 'user')
            ->has(
                ProgramMember::factory()
                    ->lecturer(),
                'members',
            )
            ->has(
                ProgramMember::factory()
                    ->count(2)
                    ->student(),
                'members',
            )
            ->has(
                ProgramOutput::factory()
                    ->journal(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->book(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->intellectualProperty(),
                'outputs',
            )
            ->has(
                ProgramReport::factory(),
                'reports',
            )
            ->create();

        Program::factory()
            ->count(2)
            ->approved()
            ->for(User::factory(), 'user')
            ->has(
                ProgramMember::factory()
                    ->lecturer(),
                'members',
            )
            ->has(
                ProgramMember::factory()
                    ->count(2)
                    ->student(),
                'members',
            )
            ->has(
                ProgramOutput::factory()
                    ->journal(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->book(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->intellectualProperty(),
                'outputs',
            )
            ->has(
                ProgramReport::factory(),
                'reports',
            )
            ->create();

        Program::factory()
            ->count(2)
            ->revision()
            ->for(User::factory(), 'user')
            ->has(
                ProgramMember::factory()
                    ->lecturer(),
                'members',
            )
            ->has(
                ProgramMember::factory()
                    ->count(2)
                    ->student(),
                'members',
            )
            ->has(
                ProgramOutput::factory()
                    ->journal(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->book(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->intellectualProperty(),
                'outputs',
            )
            ->has(
                ProgramReport::factory(),
                'reports',
            )
            ->create();

        Program::factory()
            ->count(2)
            ->rejected()
            ->for(User::factory(), 'user')
            ->has(
                ProgramMember::factory()
                    ->lecturer(),
                'members',
            )
            ->has(
                ProgramMember::factory()
                    ->count(2)
                    ->student(),
                'members',
            )
            ->has(
                ProgramOutput::factory()
                    ->journal(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->book(),
                'outputs',
            )
            ->has(
                ProgramOutput::factory()
                    ->intellectualProperty(),
                'outputs',
            )
            ->has(
                ProgramReport::factory(),
                'reports',
            )
            ->create();
    }
}
