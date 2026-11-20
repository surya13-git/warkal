<?php

namespace Database\Factories;

use App\Models\OpeningHour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OpeningHour>
 */
class OpeningHourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'day_of_week' => fake()->numberBetween(0, 6),
            'open_time' => '08:00:00',
            'close_time' => '00:00:00',
            'is_closed' => false,
        ];
    }

    /**
     * Indicate that the store is closed on this day.
     */
    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'open_time' => null,
            'close_time' => null,
            'is_closed' => true,
        ]);
    }
}
