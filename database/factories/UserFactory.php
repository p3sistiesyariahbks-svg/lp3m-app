<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Waguilar\FilamentGuardian\Facades\Guardian;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is super admin.
     */
    public function superAdmin(): Factory
    {
        return $this->state(fn (array $attributes): array => [
            'name' => 'Admin',
            'email' => 'admin@domain.com',
            'password' => Hash::make('password'),
        ])->afterCreating(function (User $user): void {
            Guardian::createSuperAdminRole('admin');
            Guardian::assignSuperAdminTo($user, 'admin');
        });
    }
}
