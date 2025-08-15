<?php

namespace App\Services\Repositories\Product;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function save(Product $product): bool;
}
