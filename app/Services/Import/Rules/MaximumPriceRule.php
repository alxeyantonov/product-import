<?php

namespace App\Services\Import\Rules;

use App\Services\Import\Dtos\ProductRow;

class MaximumPriceRule implements ImportRule
{
    public function isProductValid(ProductRow $row): bool
    {
        return $row->price < 1000;
    }
}
