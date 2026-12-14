<?php

namespace Database\Factories;

use App\Enums\UserRole;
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
            'block_number' => fake()->numberBetween(1, 10),
            'house_number' => (string) fake()->numberBetween(1, 40),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Resident,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function cleaner(): static
    {
        return $this->staff(UserRole::Cleaner);
    }

    public function verifier(): static
    {
        return $this->staff(UserRole::Verifier);
    }

    public function admin(): static
    {
        return $this->staff(UserRole::Admin);
    }

    private function staff(UserRole $role): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => $role,
            'block_number' => null,
            'house_number' => null,
        ]);
    }
}
