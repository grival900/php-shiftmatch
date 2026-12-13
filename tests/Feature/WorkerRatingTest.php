<?php

use App\Models\Booking;
use App\Models\Rating;
use App\Models\Worker;

/** @param list<int> $stars */
function workerWithRatings(array $stars): Worker
{
    $worker = Worker::factory()->create();

    foreach ($stars as $star) {
        Rating::factory()->for(Booking::factory()->for($worker))->create(['stars' => $star]);
    }

    return $worker;
}

test('the average rating uses only the ratings of that worker', function () {
    $worker = workerWithRatings([5, 4]);
    workerWithRatings([1]);

    expect($worker->averageRating())->toBe(4.5);
});

test('a worker without ratings has no average', function () {
    expect(workerWithRatings([])->averageRating())->toBeNull();
});

test('a worker is trusted after enough good ratings', function (array $stars, bool $trusted) {
    expect(workerWithRatings($stars)->isTrusted())->toBe($trusted);
})->with([
    'no ratings' => [[], false],
    'good but only four' => [[5, 5, 5, 5], false],
    'five with an average of 4.6' => [[5, 5, 5, 4, 4], true],
    'six with an average of exactly 4.5' => [[5, 5, 5, 4, 4, 4], true],
    'five with an average of 4.4' => [[5, 5, 4, 4, 4], false],
]);
