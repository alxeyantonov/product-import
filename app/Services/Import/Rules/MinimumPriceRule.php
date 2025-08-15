<?php

namespace App\Services\Import\Rules;

use App\Services\Import\Dtos\ProductRow;

class MinimumPriceRule implements ImportRule
{
    public function isProductValid(ProductRow $row): bool
    {
        return $row->price > 5;
    }
}
