<?php

namespace App\Services\Repositories\Product;

use App\Models\Product;

class FakeProductRepository implements ProductRepositoryInterface
{
    public function save(Product $product): bool
    {
        return true;
    }
}
