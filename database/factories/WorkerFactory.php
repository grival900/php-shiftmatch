<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Worker>
 */
class WorkerFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'city' => fake()->randomElement(['Antwerp', 'Bruges', 'Brussels', 'Ghent', 'Leuven']),
            'max_hours_per_week' => 40,
        ];
    }
}
