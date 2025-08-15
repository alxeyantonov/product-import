<?php

namespace Tests\Unit\Import\Rules;

use App\Services\Import\Dtos\ProductRow;
use App\Services\Import\Rules\MinimumStockRule;
use PHPUnit\Framework\TestCase;

class MinimumStockRuleTest extends TestCase
{
    public function test_product_with_stock_less_minimum_fails(): void
    {
        $rule = new MinimumStockRule;

        $row = $this->createProductWithStocks(2);

        $this->assertFalse($rule->isProductValid($row));
    }

    public function test_product_with_stock_above_minimum_passes(): void
    {
        $rule = new MinimumStockRule;

        $row = $this->createProductWithStocks(20);

        $this->assertTrue($rule->isProductValid($row));
    }

    private function createProductWithStocks(int $stock): ProductRow
    {
        return new ProductRow(
            code: 'code',
            name: 'Test',
            description: 'Desc',
            stock: $stock,
            price: 10.0
        );
    }
}
