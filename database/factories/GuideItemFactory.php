<?php

namespace Database\Factories;

use App\Models\GuideItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuideItem>
 */
class GuideItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'material' => fake()->randomElement(array_keys(config('wastewise.materials'))),
            'accepted' => true,
            'bin' => 'Blue recycling bin',
            'preparation' => 'Rinse and leave to dry.',
            'keywords' => null,
        ];
    }

    public function notAccepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'accepted' => false,
            'bin' => 'General waste',
        ]);
    }
}
