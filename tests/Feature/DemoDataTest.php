<?php

use App\Enums\ShiftStatus;
use App\Models\Company;
use App\Models\Shift;
use App\Models\User;
use App\Models\Worker;

test('the seeder creates the demo data', function () {
    $this->seed();

    expect(Company::count())->toBe(2)
        ->and(Worker::count())->toBe(30)
        ->and(Shift::where('status', ShiftStatus::Open)->count())->toBe(12)
        ->and(Shift::where('status', ShiftStatus::Filled)->count())->toBe(8);
});

test('the demo data has a trusted worker and a worker without ratings', function () {
    $this->seed();

    $regular = User::where('email', 'worker1@example.com')->sole()->worker;
    $unrated = User::where('email', 'worker30@example.com')->sole()->worker;

    expect($regular->isTrusted())->toBeTrue()
        ->and($unrated->averageRating())->toBeNull();
});
