<?php

namespace Database\Factories;

use App\Enums\RecyclingStatus;
use App\Models\RecyclingRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecyclingRecord>
 */
class RecyclingRecordFactory extends Factory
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
            'material_type' => fake()->randomElement(array_keys(config('wastewise.materials'))),
            'weight_kg' => fake()->randomFloat(2, 0.5, 8),
            'money_earned' => 0,
            'status' => RecyclingStatus::Pending,
        ];
    }

    /**
     * Mark the record as verified at the logged weight, with the sample reward applied.
     */
    public function verified(?float $verifiedWeightKg = null): static
    {
        return $this->state([
            'status' => RecyclingStatus::Verified,
            'verified_weight_kg' => fn (array $attributes): float => $verifiedWeightKg ?? (float) $attributes['weight_kg'],
            'money_earned' => fn (array $attributes): float => RecyclingRecord::rewardFor($attributes['material_type'], $verifiedWeightKg ?? (float) $attributes['weight_kg']),
            'verified_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RecyclingStatus::Rejected,
            'verified_at' => now(),
            'verifier_note' => 'Contaminated with food waste.',
        ]);
    }
}
