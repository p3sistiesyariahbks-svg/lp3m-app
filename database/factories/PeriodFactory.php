<?php

namespace Database\Factories;

use App\Enums\ProgramType;
use App\Enums\Semester;
use App\Enums\StatusType;
use App\Models\Period;
use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Period>
 */
class PeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(),
            'program_type' => fake()->randomElement([
                ProgramType::KKN,
                ProgramType::Internship,
                ProgramType::K2P,
            ]),
            'academic_year' => fake()->numerify('####/####'),
            'semester' => fake()->randomElement(Semester::class),
            'program_starts_at' => fake()->dateTimeBetween('+3 months', '+4 months'),
            'program_ends_at' => function (array $attributes): DateTime {
                return fake()->dateTimeBetween(
                    $attributes['program_starts_at'],
                    '+6 months',
                );
            },
            'registration_opens_at' => fake()->dateTimeBetween('now', '+1 week'),
            'registration_closes_at' => function (array $attributes): DateTime {
                return fake()->dateTimeBetween(
                    $attributes['registration_opens_at'],
                    $attributes['program_starts_at'],
                );
            },
            'fee' => fake()->numberBetween(100_000, 2_000_000),
            'status' => fake()->randomElement(StatusType::class),
            'published_at' => null,
        ];
    }

    /**
     * Indicate that the period is draft.
     */
    public function draft(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StatusType::Draft,
            'published_at' => null,
        ]);
    }

    /**
     * Indicate that the period is published.
     */
    public function published(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StatusType::Published,
            'published_at' => now(),
        ]);
    }

    /**
     * Indicate that the period is scheduled.
     */
    public function scheduled(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StatusType::Scheduled,
            'published_at' => fake()->dateTimeBetween('now', '+1 week'),
        ]);
    }
}
