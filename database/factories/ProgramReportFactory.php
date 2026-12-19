<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Program;
use App\Models\ProgramReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramReport>
 */
final class ProgramReportFactory extends Factory
{
    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (ProgramReport $programReport): void {
            $programReport->addMediaFromUrl('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf')
                ->toMediaCollection('file');
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'version' => 1,
            'similarity' => fake()->randomFloat(2, 0, 100),
        ];
    }
}
