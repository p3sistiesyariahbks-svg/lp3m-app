<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use Datlechin\FilamentMenuBuilder\Enums\LinkTarget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
final class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_id' => Menu::factory(),
            'parent_id' => null,
            'linkable_type' => null,
            'linkable_id' => null,
            'panel' => null,
            'title' => fake()->word(),
            'url' => fake()->url(),
            'icon' => null,
            'classes' => null,
            'target' => fake()->randomElement(LinkTarget::class),
            'order' => fake()->randomDigitNotNull(),
        ];
    }

    /**
     * Indicate that the menu item is page.
     */
    public function page(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'linkable_type' => Page::class,
            'linkable_id' => Page::factory()->published(),
            'panel' => Page::class,
            'title' => function (array $attributes): string {
                return Page::find($attributes['linkable_id'])->title;
            },
            'url' => null,
        ]);
    }

    /**
     * Indicate that the menu item is static menu.
     */
    public function staticMenu(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'panel' => 'static-menu',
        ]);
    }

    /**
     * Indicate that the menu item is custom link.
     */
    public function customLink(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'icon' => 'heroicon-o-home',
            'classes' => 'text-sm font-bold',
            'rel' => 'nofollow noopener noreferrer',
        ]);
    }

    /**
     * Indicate that the menu item is custom text.
     */
    public function customText(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'url' => null,
        ]);
    }
}
