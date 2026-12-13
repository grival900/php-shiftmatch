<?php

namespace Database\Factories;

use App\Enums\TimesheetStatus;
use App\Models\Booking;
use App\Models\Timesheet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Timesheet>
 */
class TimesheetFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'clock_in' => now()->subHours(6),
            'clock_out' => now(),
            'status' => TimesheetStatus::Submitted,
        ];
    }
}
