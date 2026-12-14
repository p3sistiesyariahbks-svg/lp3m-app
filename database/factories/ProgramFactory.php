<?php

namespace Database\Factories;

use App\Enums\FundingSource;
use App\Enums\MbkmProgram;
use App\Enums\MembershipType;
use App\Enums\ProgramStatus;
use App\Enums\ProgramType;
use App\Enums\RecognitionCategory;
use App\Enums\RegionLevel;
use App\Enums\Semester;
use App\Models\Program;
use App\Models\User;
use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'registration_id' => null,
            'program_type' => fake()->randomElement([
                ProgramType::Research,
                ProgramType::CommunityService,
                ProgramType::ResearchPublication,
                ProgramType::CommunityServicePublication,
                ProgramType::Recognition,
                ProgramType::Writing,
                ProgramType::Performance,
                ProgramType::HumanitarianProject,
                ProgramType::Entrepreneurship,
                ProgramType::VillageDevelopment,
                ProgramType::StateDefense,
            ]),
            'recognition_category' => fake()->randomElement(RecognitionCategory::class),
            'mbkm_program' => fake()->randomElement(MbkmProgram::class),
            'theme' => fake()->sentence(),
            'funding_source' => fake()->randomElement(FundingSource::class),
            'other_funding_source' => fake()->company(),
            'remarks' => fake()->sentence(),
            'location_name' => fake()->city(),
            'location_level' => fake()->randomElement(RegionLevel::class),
            'academic_year' => fake()->numerify('####/####'),
            'semester' => fake()->randomElement(Semester::class),
            'program_starts_at' => fake()->dateTimeBetween('+1 month', '+2 months'),
            'program_ends_at' => function (array $attributes): DateTime {
                return fake()->dateTimeBetween(
                    $attributes['program_starts_at'],
                    '+6 months',
                );
            },
            'sk_number' => fake()->numerify('###/SK/####'),
            'sk_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'membership_type' => fake()->randomElement(MembershipType::class),
            'video_link' => fake()->url(),
            'news_link' => fake()->url(),
            'status' => fake()->randomElement(ProgramStatus::class),
            'submitted_at' => null,
            'note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'graded_by' => null,
            'graded_at' => null,
        ];
    }

    /**
     * Indicate that the program is a draft.
     */
    public function draft(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProgramStatus::Draft,
            'submitted_at' => null,
            'note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);
    }

    /**
     * Indicate that the program is submitted.
     */
    public function submitted(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProgramStatus::Submitted,
            'submitted_at' => now(),
            'note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ])->afterCreating(function (Program $program): void {
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('assignment-letter', 'local');
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('reply-letter', 'local');
            $program->addMediaFromUrl('https://picsum.photos/200/300')
                ->toMediaCollection('documentation', 'public');
        });
    }

    /**
     * Indicate that the program is approved.
     */
    public function approved(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProgramStatus::Approved,
            'submitted_at' => now(),
            'note' => null,
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ])->afterCreating(function (Program $program): void {
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('assignment-letter', 'local');
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('reply-letter', 'local');
            $program->addMediaFromUrl('https://picsum.photos/200/300')
                ->toMediaCollection('documentation', 'public');
        });
    }

    /**
     * Indicate that the program needs revision.
     */
    public function revision(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProgramStatus::Revision,
            'submitted_at' => now(),
            'note' => 'Please complete the report.',
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ])->afterCreating(function (Program $program): void {
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('assignment-letter', 'local');
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('reply-letter', 'local');
            $program->addMediaFromUrl('https://picsum.photos/200/300')
                ->toMediaCollection('documentation', 'public');
        });
    }

    /**
     * Indicate that the program is rejected.
     */
    public function rejected(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProgramStatus::Rejected,
            'submitted_at' => now(),
            'note' => 'The program does not meet the requirements.',
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ])->afterCreating(function (Program $program): void {
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('assignment-letter', 'local');
            $program->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('reply-letter', 'local');
            $program->addMediaFromUrl('https://picsum.photos/200/300')
                ->toMediaCollection('documentation', 'public');
        });
    }
}
