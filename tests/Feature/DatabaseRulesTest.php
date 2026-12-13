<?php

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Shift;
use App\Models\Timesheet;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

test('tests run on their own database', function () {
    expect(DB::getDatabaseName())->toBe('shiftmatch_test');
});

test('a worker cannot be booked twice for the same shift', function () {
    $booking = Booking::factory()->create();

    Booking::factory()->for($booking->shift)->for($booking->worker)->create();
})->throws(UniqueConstraintViolationException::class);

test('a booking can only be rated once', function () {
    $booking = Booking::factory()->create();

    Rating::factory()->for($booking)->count(2)->create();
})->throws(UniqueConstraintViolationException::class);

test('the database refuses impossible values', function (string $model, array $values) {
    expect(fn () => $model::factory()->create($values))
        ->toThrow(QueryException::class, 'violates check constraint');
})->with([
    'no spots' => [Shift::class, ['spots' => 0]],
    'negative rate' => [Shift::class, ['hourly_rate_cents' => -100]],
    'shift ends before it starts' => [Shift::class, ['starts_at' => '2026-12-14 14:00', 'ends_at' => '2026-12-14 08:00']],
    'weekday 8' => [Availability::class, ['weekday' => 8]],
    'clock-out before clock-in' => [Timesheet::class, ['clock_in' => '2026-12-14 14:00', 'clock_out' => '2026-12-14 08:00']],
    'zero stars' => [Rating::class, ['stars' => 0]],
    'six stars' => [Rating::class, ['stars' => 6]],
]);
