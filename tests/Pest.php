<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Feature tests boot the full Laravel app and start with an empty database.
// Unit tests stay plain PHP, so they run fast.
pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');
