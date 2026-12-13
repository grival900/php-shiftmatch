<?php

use App\Enums\InvitationStatus;
use App\Enums\ShiftStatus;
use App\Enums\TimesheetStatus;
use App\Models\Invitation;
use App\Models\Shift;
use App\Models\Timesheet;
use App\Models\User;

test('new records start with the right status', function () {
    expect((new Shift)->status)->toBe(ShiftStatus::Open)
        ->and((new Invitation)->status)->toBe(InvitationStatus::Pending)
        ->and((new Timesheet)->status)->toBe(TimesheetStatus::Open);
});

test('the role cannot be set through mass assignment', function () {
    $user = new User(['name' => 'Eve', 'role' => 'planner']);

    expect($user->role)->toBeNull();
});

test('calculating with a date does not change the original', function () {
    $shift = Shift::factory()->create(['starts_at' => '2026-12-14 08:00:00', 'ends_at' => '2026-12-14 14:00:00']);

    $shift->starts_at->addHours(6);

    expect($shift->starts_at->format('H:i'))->toBe('08:00');
});
