<?php

namespace Database\Factories;

use App\Enums\RoleType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
            $user->assignRole(RoleType::SuperAdmin);
        });
    }

    /**
     * Indicate that the user is admin.
     */
    public function admin(): Factory
    {
        return $this->afterCreating(function (User $user): void {
            $user->assignRole(RoleType::Admin);
        });
    }

    /**
     * Indicate that the user is operator.
     */
    public function operator(): Factory
    {
        return $this->afterCreating(function (User $user): void {
            $user->assignRole(RoleType::Operator);
        });
    }

    /**
     * Indicate that the user is supervisor.
     */
    public function supervisor(): Factory
    {
        return $this->afterCreating(function (User $user): void {
            $user->assignRole(RoleType::Supervisor);
        });
    }

    /**
     * Indicate that the user is user.
     */
    public function user(): Factory
    {
        return $this->afterCreating(function (User $user): void {
            $user->assignRole(RoleType::User);
        });
    }
}
