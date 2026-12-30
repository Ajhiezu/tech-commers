<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategorySeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Enable pdo_sqlite to run the isolated category seeder tests.');
        }

        // Only migrate an isolated in-memory database, never the configured demo/local database.
        config([
            'database.default' => 'category_seeder_test',
            'database.connections.category_seeder_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);

        (require database_path('migrations/2026_04_20_100006_create_categories_table.php'))->up();
    }

    protected function tearDown(): void
    {
        DB::purge('category_seeder_test');

        parent::tearDown();
    }

    public function test_seeding_twice_does_not_duplicate_categories(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertSame(50, Category::count());
        $this->assertSame(10, Category::roots()->count());
        $this->assertSame(40, Category::whereNotNull('parent_id')->count());
    }

    public function test_existing_categories_are_preserved_and_missing_children_are_added(): void
    {
        $existing = Category::create([
            'slug' => 'elektronik',
            'name' => 'Elektronik Pilihan',
            'is_active' => false,
            'sort_order' => 99,
        ]);

        $this->seed(CategorySeeder::class);

        $this->assertSame(50, Category::count());
        $this->assertSame($existing->id, Category::where('slug', 'elektronik')->firstOrFail()->id);
        $this->assertSame('Elektronik Pilihan', $existing->fresh()->name);
        $this->assertFalse($existing->fresh()->is_active);
        $this->assertSame(99, $existing->fresh()->sort_order);
        $this->assertSame(4, $existing->children()->count());
    }
}
