<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;

abstract class ConcurrencyTestCase extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        // Decide before the database is prepared: truncating an in-memory
        // SQLite database here would leave state behind for later tests.
        if (! in_array(env('DB_CONNECTION'), ['mysql', 'mariadb'], true)) {
            $this->markTestSkipped('Row locking needs MySQL or MariaDB; SQLite ignores FOR UPDATE.');
        }

        parent::setUp();
    }
}
