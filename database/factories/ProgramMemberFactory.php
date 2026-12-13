<?php

namespace Database\Factories;

use App\Enums\MemberRole;
use App\Enums\MemberType;
use App\Models\Program;
use App\Models\ProgramMember;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramMember>
 */
class ProgramMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'member_type' => fake()->randomElement(MemberType::class),
            'name' => fake()->name(),
            'identity_number' => fake()->unique()->numerify('##########'),
            'study_program_id' => StudyProgram::factory(),
            'member_role' => fake()->randomElement(MemberRole::class),
            'activeness_score' => null,
            'discipline_score' => null,
            'ethics_score' => null,
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the member is a lecturer.
     */
    public function lecturer(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'member_type' => MemberType::Lecturer,
        ]);
    }

    /**
     * Indicate that the member is a student.
     */
    public function student(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'member_type' => MemberType::Student,
        ]);
    }

    /**
     * Indicate that the member is graded.
     */
    public function graded(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'activeness_score' => fake()->numberBetween(60, 100),
            'discipline_score' => fake()->numberBetween(60, 100),
            'ethics_score' => fake()->numberBetween(60, 100),
        ]);
    }
}
