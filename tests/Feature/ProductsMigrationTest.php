<?php

namespace Tests\Feature;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class ProductsMigrationTest extends TestCase
{
    private function runMigration(string $version, bool $indexExists = false): void
    {
        Schema::swap(Mockery::mock(\Illuminate\Database\Schema\Builder::class));

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('getDriverName')->once()->andReturn('mysql');
        $connection->shouldReceive('getServerVersion')->once()->andReturn($version);
        DB::shouldReceive('connection')->once()->andReturn($connection);

        // Simulate the existing table left by the failed migration. It must survive the retry.
        Schema::shouldReceive('hasTable')->with('products')->once()->andReturn(true);
        Schema::shouldReceive('create')->never();
        Schema::shouldReceive('dropIfExists')->never();

        if (str_contains(strtolower($version), 'tidb')) {
            Schema::shouldReceive('hasIndex')->never();
            DB::shouldReceive('statement')->never();
        } else {
            Schema::shouldReceive('hasIndex')->with('products', 'fulltext_index')->once()->andReturn($indexExists);
            if ($indexExists) {
                DB::shouldReceive('statement')->never();
            } else {
                DB::shouldReceive('statement')
                    ->with('ALTER TABLE products ADD FULLTEXT INDEX fulltext_index (name, description)')
                    ->once()->andReturn(true);
            }
        }

        (require database_path('migrations/2026_04_20_100007_create_products_table.php'))->up();
    }

    public function test_tidb_can_resume_without_recreating_the_table_or_adding_fulltext(): void
    {
        $this->runMigration('8.0.11-TiDB-v8.5.0');
    }

    public function test_mysql_still_adds_the_missing_fulltext_index(): void
    {
        $this->runMigration('8.0.42');
    }

    public function test_mysql_does_not_recreate_an_existing_index(): void
    {
        $this->runMigration('8.0.42', true);
    }
}
