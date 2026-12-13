<?php

namespace Database\Seeders;

use App\Models\Guardian;
use App\Models\Period;
use App\Models\Placement;
use App\Models\Program;
use App\Models\ProgramMember;
use App\Models\ProgramOutput;
use App\Models\ProgramReport;
use App\Models\Registration;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Period::factory()
            ->count(2)
            ->draft()
            ->has(
                Placement::factory()
                    ->count(4)
                    ->for(User::factory(), 'supervisor'),
                'placements',
            )
            ->create();

        Period::factory()
            ->count(2)
            ->published()
            ->has(
                Placement::factory()
                    ->count(4)
                    ->for(User::factory(), 'supervisor')
                    ->has(
                        Registration::factory()
                            ->draft(),
                        'registrations',
                    )
                    ->has(
                        Registration::factory()
                            ->submitted()
                            ->state(fn (array $attributes): array => [
                                'user_id' => User::factory()
                                    ->has(
                                        StudentProfile::factory()
                                            ->state(fn (array $attributes, User $user): array => [
                                                'name' => $user->name,
                                            ]),
                                        'studentProfile',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->father(),
                                        'guardians',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->mother(),
                                        'guardians',
                                    ),
                            ]),
                        'registrations',
                    )
                    ->has(
                        Registration::factory()
                            ->approved()
                            ->state(fn (array $attributes): array => [
                                'user_id' => User::factory()
                                    ->has(
                                        StudentProfile::factory()
                                            ->state(fn (array $attributes, User $user): array => [
                                                'name' => $user->name,
                                            ]),
                                        'studentProfile',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->father(),
                                        'guardians',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->mother(),
                                        'guardians',
                                    ),
                            ])
                            ->has(
                                Program::factory()
                                    ->draft()
                                    ->state(fn (array $attributes, Registration $registration): array => [
                                        'user_id' => $registration->user_id,
                                        'program_type' => $registration->period->program_type,
                                        'academic_year' => $registration->period->academic_year,
                                        'semester' => $registration->period->semester,
                                        'location_name' => $registration->placement->location->name,
                                        'program_starts_at' => $registration->period->program_starts_at,
                                        'program_ends_at' => $registration->period->program_ends_at,
                                    ])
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
                                    ),
                                'programs',
                            )
                            ->has(
                                Program::factory()
                                    ->submitted()
                                    ->state(fn (array $attributes, Registration $registration): array => [
                                        'user_id' => $registration->user_id,
                                        'program_type' => $registration->period->program_type,
                                        'academic_year' => $registration->period->academic_year,
                                        'semester' => $registration->period->semester,
                                        'location_name' => $registration->placement->location->name,
                                        'program_starts_at' => $registration->period->program_starts_at,
                                        'program_ends_at' => $registration->period->program_ends_at,
                                    ])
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
                                    ),
                                'programs',
                            )
                            ->has(
                                Program::factory()
                                    ->approved()
                                    ->state(fn (array $attributes, Registration $registration): array => [
                                        'user_id' => $registration->user_id,
                                        'program_type' => $registration->period->program_type,
                                        'academic_year' => $registration->period->academic_year,
                                        'semester' => $registration->period->semester,
                                        'location_name' => $registration->placement->location->name,
                                        'program_starts_at' => $registration->period->program_starts_at,
                                        'program_ends_at' => $registration->period->program_ends_at,
                                    ])
                                    ->has(
                                        ProgramMember::factory()
                                            ->lecturer(),
                                        'members',
                                    )
                                    ->has(
                                        ProgramMember::factory()
                                            ->count(2)
                                            ->student()
                                            ->graded(),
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
                                    ),
                                'programs',
                            )
                            ->has(
                                Program::factory()
                                    ->revision()
                                    ->state(fn (array $attributes, Registration $registration): array => [
                                        'user_id' => $registration->user_id,
                                        'program_type' => $registration->period->program_type,
                                        'academic_year' => $registration->period->academic_year,
                                        'semester' => $registration->period->semester,
                                        'location_name' => $registration->placement->location->name,
                                        'program_starts_at' => $registration->period->program_starts_at,
                                        'program_ends_at' => $registration->period->program_ends_at,
                                    ])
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
                                    ),
                                'programs',
                            )
                            ->has(
                                Program::factory()
                                    ->rejected()
                                    ->state(fn (array $attributes, Registration $registration): array => [
                                        'user_id' => $registration->user_id,
                                        'program_type' => $registration->period->program_type,
                                        'academic_year' => $registration->period->academic_year,
                                        'semester' => $registration->period->semester,
                                        'location_name' => $registration->placement->location->name,
                                        'program_starts_at' => $registration->period->program_starts_at,
                                        'program_ends_at' => $registration->period->program_ends_at,
                                    ])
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
                                    ),
                                'programs',
                            ),
                        'registrations',
                    )
                    ->has(
                        Registration::factory()
                            ->revision()
                            ->state(fn (array $attributes): array => [
                                'user_id' => User::factory()
                                    ->has(
                                        StudentProfile::factory()
                                            ->state(fn (array $attributes, User $user): array => [
                                                'name' => $user->name,
                                            ]),
                                        'studentProfile',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->father(),
                                        'guardians',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->mother(),
                                        'guardians',
                                    ),
                            ]),
                        'registrations',
                    )
                    ->has(
                        Registration::factory()
                            ->rejected()
                            ->state(fn (array $attributes): array => [
                                'user_id' => User::factory()
                                    ->has(
                                        StudentProfile::factory()
                                            ->state(fn (array $attributes, User $user): array => [
                                                'name' => $user->name,
                                            ]),
                                        'studentProfile',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->father(),
                                        'guardians',
                                    )
                                    ->has(
                                        Guardian::factory()
                                            ->mother(),
                                        'guardians',
                                    ),
                            ]),
                        'registrations',
                    ),
                'placements',
            )
            ->create();

        Period::factory()
            ->count(2)
            ->scheduled()
            ->has(
                Placement::factory()
                    ->count(4)
                    ->for(User::factory(), 'supervisor'),
                'placements',
            )
            ->create();
    }
}
