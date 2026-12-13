<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Planner;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Planner>
 */
class PlannerFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->planner(),
            'company_id' => Company::factory(),
        ];
    }
}
