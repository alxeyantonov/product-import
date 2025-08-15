<?php

namespace Tests\Feature\Repositories;

use App\Models\Product;
use App\Services\Repositories\Product\MysqlProductRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MysqlProductRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_save_insert_new_product(): void
    {
        $repo = new MysqlProductRepository;

        $product = new Product([
            'code' => 'P1',
            'name' => 'Test Product',
            'description' => 'Some desc',
            'stock' => 10,
            'price' => 9.99,
        ]);

        $result = $repo->save($product);

        $this->assertTrue($result);

        $this->assertDatabaseHas(Product::class, [
            'code' => 'P1',
            'name' => 'Test Product',
            'stock' => 10,
            'price' => 9.99,
        ]);
    }

    public function test_save_updates_existing_product(): void
    {
        $repo = new MysqlProductRepository;

        $repo->save(new Product([
            'code' => 'P1',
            'name' => 'Old name',
            'description' => 'Old desc',
            'stock' => 5,
            'price' => 5.00,
        ]));

        $repo->save(new Product([
            'code' => 'P1',
            'name' => 'New name',
            'description' => 'New desc',
            'stock' => 15,
            'price' => 12.50,
        ]));

        $this->assertDatabaseHas(Product::class, [
            'code' => 'P1',
            'name' => 'New name',
            'stock' => 15,
            'price' => 12.50,
        ]);

        $this->assertDatabaseCount(Product::class, 1);
    }
}
