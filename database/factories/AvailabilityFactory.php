<?php

namespace Database\Factories;

use App\Models\Availability;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Availability>
 */
class AvailabilityFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'worker_id' => Worker::factory(),
            'weekday' => fake()->numberBetween(1, 7),
            'from_time' => '08:00',
            'to_time' => '18:00',
        ];
    }
}
