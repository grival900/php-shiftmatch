<?php

use Tests\TestCase;

// Feature tests boot the full Laravel app. Unit tests stay plain PHP, so they run fast.
pest()->extend(TestCase::class)->in('Feature');
