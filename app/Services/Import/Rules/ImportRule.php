<?php

namespace App\Services\Import\Rules;

use App\Services\Import\Dtos\ProductRow;

interface ImportRule
{
    public function isProductValid(ProductRow $row): bool;
}
