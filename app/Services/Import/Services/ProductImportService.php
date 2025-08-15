<?php

namespace App\Services\Import\Services;

use App\Services\Import\Dtos\ImportResult;
use App\Services\Import\Dtos\ProductRow;
use App\Services\Import\Mappers\ProductRowToModelMapper;
use App\Services\Import\Readers\ProductReaderInterface;
use App\Services\Import\Rules\ImportRule;
use App\Services\Repositories\Product\ProductRepositoryInterface;

readonly class ProductImportService
{
    private ProductRowToModelMapper $mapper;

    /** @param ImportRule[] $rules */
    public function __construct(
        private ProductReaderInterface $productReader,
        private ProductRepositoryInterface $productRepository,
        private array $rules = [],
    ) {
        $this->mapper = new ProductRowToModelMapper;
    }

    public function import(): ImportResult
    {
        $result = new ImportResult;
        foreach ($this->productReader->read() as $item) {
            $result->processed++;
            if ($item->isValid()) {
                if ($this->validateRow($item->row)) {
                    $model = $this->mapper->map($item->row);

                    $save = $this->productRepository->save($model);

                    if ($save) {
                        $result->success++;
                    } else {
                        $result->errors[] = $item->raw;
                    }

                } else {
                    $result->skipped[] = $item->raw;
                }
            } else {
                $result->errors[] = $item->raw.' | '.$item->error;
            }
        }

        return $result;
    }

    private function validateRow(ProductRow $row): bool
    {
        foreach ($this->rules as $rule) {
            $result = $rule->isProductValid($row);
            if (! $result) {
                return false;
            }
        }

        return true;
    }
}
