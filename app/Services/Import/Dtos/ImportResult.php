<?php

namespace App\Services\Import\Dtos;

class ImportResult
{
    public function __construct(
        public int $processed = 0,
        public int $success = 0,
        public array $skipped = [],
        public array $errors = [],
    ) {}
}
