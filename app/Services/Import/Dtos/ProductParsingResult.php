<?php

namespace App\Services\Import\Dtos;

readonly class ProductParsingResult
{
    public function __construct(
        public ?ProductRow $row = null,
        public ?string $error = null,
        public ?string $raw = null,
    ) {}

    public function isValid(): bool
    {
        return $this->row && $this->raw && ! $this->error;
    }
}
