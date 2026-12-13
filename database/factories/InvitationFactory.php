<?php

namespace Database\Factories;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\Shift;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'shift_id' => Shift::factory(),
            'worker_id' => Worker::factory(),
            'score' => fake()->numberBetween(50, 100),
            'status' => InvitationStatus::Pending,
        ];
    }
}
