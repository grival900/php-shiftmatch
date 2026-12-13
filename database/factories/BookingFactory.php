<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Shift;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'shift_id' => Shift::factory(),
            'worker_id' => Worker::factory(),
        ];
    }
}
