<?php

namespace Database\Seeders;

use App\Enums\InvitationStatus;
use App\Enums\ShiftStatus;
use App\Enums\TimesheetStatus;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\Planner;
use App\Models\Rating;
use App\Models\Shift;
use App\Models\Skill;
use App\Models\Timesheet;
use App\Models\User;
use App\Models\Worker;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

/**
 * Demo data: 2 companies, 30 workers, 12 upcoming shifts and 8 finished ones.
 * Every demo account uses the password "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $companies = $this->createCompanies();
        $skills = $this->createSkills();
        $workers = $this->createWorkers($skills);

        $this->createUpcomingShifts($companies, $skills);
        $this->createFinishedShifts($companies, $workers);
    }

    /** @return Collection<int, Company> */
    private function createCompanies(): Collection
    {
        $companies = Company::factory()->createMany([
            ['name' => 'Ghent Logistics'],
            ['name' => 'Antwerp Events'],
        ]);

        foreach ($companies as $index => $company) {
            $number = $index + 1;

            Planner::factory()
                ->for($company)
                ->for(User::factory()->planner()->state(['email' => "planner{$number}@example.com"]))
                ->create();
        }

        return $companies;
    }

    /** @return Collection<int, Skill> */
    private function createSkills(): Collection
    {
        return Skill::factory()->createMany([
            ['name' => 'Order picker'],
            ['name' => 'Forklift driver'],
            ['name' => 'Bartender'],
            ['name' => 'Waiter'],
            ['name' => 'Event crew'],
        ]);
    }

    /**
     * @param  Collection<int, Skill>  $skills
     * @return Collection<int, Worker>
     */
    private function createWorkers(Collection $skills): Collection
    {
        $workers = new Collection;

        foreach (range(1, 30) as $number) {
            $worker = Worker::factory()
                ->for(User::factory()->state(['email' => "worker{$number}@example.com"]))
                ->create();

            $worker->skills()->attach($skills->random(2));

            foreach (fake()->randomElements(range(1, 7), 4) as $weekday) {
                Availability::factory()->for($worker)->create(['weekday' => $weekday]);
            }

            $workers->push($worker);
        }

        return $workers;
    }

    /**
     * @param  Collection<int, Company>  $companies
     * @param  Collection<int, Skill>  $skills
     */
    private function createUpcomingShifts(Collection $companies, Collection $skills): void
    {
        foreach (range(1, 12) as $daysAhead) {
            $startsAt = $this->nineInTheMorning()->addDays($daysAhead);

            Shift::factory()
                ->for($companies->random())
                ->for($skills->random())
                ->create([
                    'starts_at' => $startsAt->utc(),
                    'ends_at' => $startsAt->addHours(6)->utc(),
                ]);
        }
    }

    /**
     * Worker 1, 2 and 3 did the last six shifts, so they have enough ratings for the trusted badge.
     * Worker 4, 5 and 6 did the two before that.
     *
     * @param  Collection<int, Company>  $companies
     * @param  Collection<int, Worker>  $workers
     */
    private function createFinishedShifts(Collection $companies, Collection $workers): void
    {
        $orderPicker = Skill::where('name', 'Order picker')->firstOrFail();
        $regulars = $workers->slice(0, 3);
        $newcomers = $workers->slice(3, 3);

        foreach ($regulars->concat($newcomers) as $worker) {
            $worker->skills()->syncWithoutDetaching($orderPicker);
        }

        foreach (range(1, 8) as $daysAgo) {
            $startsAt = $this->nineInTheMorning()->subDays($daysAgo);

            $shift = Shift::factory()
                ->for($companies->random())
                ->for($orderPicker)
                ->create([
                    'starts_at' => $startsAt->utc(),
                    'ends_at' => $startsAt->addHours(6)->utc(),
                    'spots' => 3,
                    'status' => ShiftStatus::Filled,
                ]);

            foreach ($daysAgo <= 6 ? $regulars : $newcomers as $worker) {
                // Worker 1 always gets five stars, so the demo has at least one trusted worker.
                $stars = $worker->is($workers->first()) ? 5 : fake()->numberBetween(3, 5);

                $this->completeShift($shift, $worker, $stars);
            }
        }
    }

    private function completeShift(Shift $shift, Worker $worker, int $stars): void
    {
        Invitation::factory()->for($shift)->for($worker)->create(['status' => InvitationStatus::Accepted]);

        $booking = Booking::factory()->for($shift)->for($worker)->create();

        Timesheet::factory()->for($booking)->create([
            'clock_in' => $shift->starts_at,
            'clock_out' => $shift->ends_at,
            'status' => TimesheetStatus::Approved,
        ]);

        Rating::factory()->for($booking)->create(['stars' => $stars]);
    }

    /** Shifts start at 9:00 Belgian time. Call utc() before saving, because the database stores UTC. */
    private function nineInTheMorning(): CarbonImmutable
    {
        return now('Europe/Brussels')->setTime(9, 0);
    }
}
