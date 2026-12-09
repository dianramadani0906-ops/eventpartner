<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $db = config('database.connections.mysql.database');
        if ($db !== 'eventpartner_testing') {
            $this->fail("Safety guard: tests must run against 'eventpartner_testing', got '{$db}'.");
        }
    }
}
