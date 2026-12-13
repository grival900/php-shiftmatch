<?php

use App\Enums\ShiftStatus;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

test('a worker cannot be booked twice for the same shift', function () {
    $booking = Booking::factory()->create();

    Booking::factory()->for($booking->shift)->for($booking->worker)->create();
})->throws(UniqueConstraintViolationException::class);

test('a booking can only be rated once', function () {
    $booking = Booking::factory()->create();

    Rating::factory()->for($booking)->count(2)->create();
})->throws(UniqueConstraintViolationException::class);

test('a new shift is open by default', function () {
    $shift = Shift::factory()->make();
    unset($shift->status);
    $shift->save();

    expect($shift->refresh()->status)->toBe(ShiftStatus::Open);
});

test('the role cannot be set through mass assignment', function () {
    $user = new User(['name' => 'Eve', 'role' => 'planner']);

    expect($user->role)->toBeNull();
});
