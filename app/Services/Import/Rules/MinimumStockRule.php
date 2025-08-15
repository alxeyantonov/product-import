<?php

namespace App\Services\Import\Rules;

use App\Services\Import\Dtos\ProductRow;

class MinimumStockRule implements ImportRule
{
    public function isProductValid(ProductRow $row): bool
    {
        return $row->stock > 10;
    }
}
