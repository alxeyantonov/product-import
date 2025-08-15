<?php

namespace App\Services\Import\Readers;

use App\Services\Import\Dtos\ProductParsingResult;

interface ProductReaderInterface
{
    /** @return ProductParsingResult[]  */
    public function read(): iterable;
}
