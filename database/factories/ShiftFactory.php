<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Shift;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shift>
 */
class ShiftFactory extends Factory
{
    public const CITIES = ['Antwerp', 'Bruges', 'Brussels', 'Ghent', 'Leuven'];

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $startsAt = now()->addDays(fake()->numberBetween(1, 14))->setTime(8, 0);

        return [
            'company_id' => Company::factory(),
            'skill_id' => Skill::factory(),
            'location_city' => fake()->randomElement(self::CITIES),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHours(6),
            'hourly_rate_cents' => fake()->numberBetween(1400, 2200),
            'spots' => fake()->numberBetween(1, 4),
        ];
    }
}
