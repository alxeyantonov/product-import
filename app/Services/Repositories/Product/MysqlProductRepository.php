<?php

namespace App\Services\Repositories\Product;

use App\Models\Product;
use Illuminate\Database\QueryException;

class MysqlProductRepository implements ProductRepositoryInterface
{
    public function save(Product $product): bool
    {
        try {
            $attributes = $product->getAttributes();
            Product::upsert($attributes, 'code', collect($attributes)->except('created_at')->toArray());
        } catch (QueryException $exception) {
            return false;
        }

        return true;
    }
}
