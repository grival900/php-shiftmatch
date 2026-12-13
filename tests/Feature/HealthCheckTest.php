<?php

use Illuminate\Support\Facades\DB;

test('the health check responds', function () {
    $this->get('/up')->assertOk();
});

test('tests run on their own Postgres database', function () {
    $this->assertDatabaseEmpty('users');

    expect(DB::connection()->getDatabaseName())->toBe('shiftmatch_test');
});
