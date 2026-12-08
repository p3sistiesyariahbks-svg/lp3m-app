<?php

namespace Database\Factories;

use App\Enums\ExpectedOutputType;
use App\Enums\IntellectualPropertyType;
use App\Enums\PublicationMedia;
use App\Models\Program;
use App\Models\ProgramOutput;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramOutput>
 */
class ProgramOutputFactory extends Factory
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
            'output_type' => fake()->randomElement(ExpectedOutputType::class),
            'journal_name' => fake()->sentence(3),
            'publication_media' => fake()->randomElement(PublicationMedia::class),
            'article_link' => fake()->url(),
            'book_title' => fake()->sentence(4),
            'isbn' => fake()->isbn13(),
            'publisher' => fake()->company(),
            'ip_name' => fake()->sentence(3),
            'ip_type' => fake()->randomElement(IntellectualPropertyType::class),
            'certificate_number' => fake()->numerify('EC##########'),
            'certificate_year' => fake()->year(),
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the output is a journal.
     */
    public function journal(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'output_type' => ExpectedOutputType::Journal,
            'journal_name' => fake()->sentence(3),
            'publication_media' => fake()->randomElement(PublicationMedia::class),
            'article_link' => fake()->url(),
            'book_title' => null,
            'isbn' => null,
            'publisher' => null,
            'ip_name' => null,
            'ip_type' => null,
            'certificate_number' => null,
            'certificate_year' => null,
        ]);
    }

    /**
     * Indicate that the output is a book.
     */
    public function book(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'output_type' => ExpectedOutputType::Book,
            'journal_name' => null,
            'publication_media' => null,
            'article_link' => null,
            'book_title' => fake()->sentence(4),
            'isbn' => fake()->isbn13(),
            'publisher' => fake()->company(),
            'ip_name' => null,
            'ip_type' => null,
            'certificate_number' => null,
            'certificate_year' => null,
        ]);
    }

    /**
     * Indicate that the output is an intellectual property.
     */
    public function intellectualProperty(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'output_type' => ExpectedOutputType::IntellectualProperty,
            'journal_name' => null,
            'publication_media' => null,
            'article_link' => null,
            'book_title' => null,
            'isbn' => null,
            'publisher' => null,
            'ip_name' => fake()->sentence(3),
            'ip_type' => fake()->randomElement(IntellectualPropertyType::class),
            'certificate_number' => fake()->numerify('EC##########'),
            'certificate_year' => fake()->year(),
        ]);
    }
}
