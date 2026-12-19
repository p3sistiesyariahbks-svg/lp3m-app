<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DegreeLevel;
use App\Models\Department;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
final class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'name' => fake()->words(4, true),
            'code' => fake()->unique()->numerify('#####'),
            'degree' => fake()->randomElement(DegreeLevel::class),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the study program is inactive.
     */
    public function inactive(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
