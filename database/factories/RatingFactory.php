<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'stars' => fake()->numberBetween(1, 5),
            'comment' => null,
        ];
    }
}
