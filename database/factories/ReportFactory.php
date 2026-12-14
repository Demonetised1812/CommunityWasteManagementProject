<?php

namespace Database\Factories;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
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
            'category' => fake()->randomElement(array_keys(config('wastewise.report_categories'))),
            'block_number' => fake()->numberBetween(1, 10),
            'location_detail' => fake()->randomElement(['Beside the playground', 'Near the main gate', 'Behind the surau', 'Car park, level 1']),
            'description' => fake()->sentence(12),
            'status' => ReportStatus::Pending,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => ['status' => ReportStatus::InProgress]);
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReportStatus::Resolved,
            'resolved_at' => now(),
        ]);
    }
}
