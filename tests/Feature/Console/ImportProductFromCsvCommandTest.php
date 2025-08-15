<?php

namespace Tests\Feature\Console;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportProductFromCsvCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_imports_products_correctly(): void
    {
        $path = base_path('tests/Stubs/Csv/mix_products.csv');

        $this->artisan('products:csv-import', [
            'file' => $path,
        ])
            ->expectsOutput("Start products from {$path}")
            ->expectsOutput('Test mode: no')
            ->expectsOutput('Importing finished!')
            ->expectsOutput('Processed: 4')
            ->expectsOutput('Success: 2')
            ->expectsOutput('Skipped: 1')
            ->expectsOutput('Errors: 1')
            ->assertExitCode(0);

        $this->assertDatabaseCount(Product::class, 2);

        $this->assertDatabaseHas(Product::class, [
            'code' => 'CODE1',
            'name' => 'Name1',
            'description' => 'Description1',
            'price' => 50.12,
            'stock' => 11,
            'discontinued_at' => now(),
        ]);

        $this->assertDatabaseHas(Product::class, [
            'code' => 'CODE3',
            'name' => 'Name3',
            'description' => 'Description3',
            'price' => 200.50,
            'stock' => 1100,
            'discontinued_at' => null,
        ]);
    }

    public function test_command_run_in_test_mode(): void
    {
        $path = base_path('tests/Stubs/Csv/mix_products.csv');

        $this->artisan('products:csv-import', [
            'file' => $path,
            '--test' => true,
        ])
            ->expectsOutput("Start products from {$path}")
            ->expectsOutput('Test mode: yes')
            ->expectsOutput('Importing finished!')
            ->expectsOutput('Processed: 4')
            ->expectsOutput('Success: 2')
            ->expectsOutput('Skipped: 1')
            ->expectsOutput('Errors: 1')
            ->assertExitCode(0);

        $this->assertDatabaseCount(Product::class, 0);
    }
}
