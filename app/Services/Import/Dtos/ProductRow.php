<?php

namespace App\Services\Import\Dtos;

use DateTimeInterface;

readonly class ProductRow
{
    public function __construct(
        public string $code,
        public string $name,
        public string $description,
        public int $stock,
        public float $price,
        public ?DateTimeInterface $discontinued_at = null,
    ) {}
}
