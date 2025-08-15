<?php

namespace Tests\Unit\Import\Rules;

use App\Services\Import\Dtos\ProductRow;
use App\Services\Import\Rules\MinimumPriceRule;
use PHPUnit\Framework\TestCase;

class MinimumPriceRuleTest extends TestCase
{
    public function test_product_with_low_price_fails(): void
    {
        $rule = new MinimumPriceRule;

        $row = $this->createProductWithPrice(4.99);

        $this->assertFalse($rule->isProductValid($row));
    }

    public function test_product_with_price_above_minimum_passes(): void
    {
        $rule = new MinimumPriceRule;

        $row = $this->createProductWithPrice(6);

        $this->assertTrue($rule->isProductValid($row));
    }

    private function createProductWithPrice(float $price): ProductRow
    {
        return new ProductRow(
            code: 'code',
            name: 'Test',
            description: 'Desc',
            stock: 5,
            price: $price
        );
    }
}
