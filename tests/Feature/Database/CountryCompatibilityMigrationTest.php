<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CountryCompatibilityMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_countries_table_has_default_flag_on_fresh_migrate(): void
    {
        $this->assertTrue(Schema::hasColumn('countries', 'is_default'));
    }
}