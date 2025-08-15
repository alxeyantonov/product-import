<?php

namespace App\Services\Import\Mappers;

use App\Models\Product;
use App\Services\Import\Dtos\ProductRow;

class ProductRowToModelMapper
{
    public function map(ProductRow $productRow): Product
    {
        $model = new Product;
        $model->code = $productRow->code;
        $model->name = $productRow->name;
        $model->description = $productRow->description;
        $model->stock = $productRow->stock;
        $model->price = $productRow->price;
        $model->discontinued_at = $productRow->discontinued_at;

        return $model;
    }
}
