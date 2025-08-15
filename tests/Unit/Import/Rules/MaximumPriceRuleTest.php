<?php

namespace Tests\Unit\Import\Rules;

use App\Services\Import\Dtos\ProductRow;
use App\Services\Import\Rules\MaximumPriceRule;
use PHPUnit\Framework\TestCase;

class MaximumPriceRuleTest extends TestCase
{
    public function test_product_with_above_maximum_price_fails(): void
    {
        $rule = new MaximumPriceRule;

        $row = $this->createProductWithPrice(2000);

        $this->assertFalse($rule->isProductValid($row));
    }

    public function test_product_with_price_less_maximum_passes(): void
    {
        $rule = new MaximumPriceRule;

        $row = $this->createProductWithPrice(500);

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
