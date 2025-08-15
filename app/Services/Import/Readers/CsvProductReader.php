<?php

namespace App\Services\Import\Readers;

use App\Services\Import\Dtos\ProductParsingResult;
use App\Services\Import\Dtos\ProductRow;
use League\Csv\Bom;
use League\Csv\CharsetConverter;
use League\Csv\Reader;

class CsvProductReader implements ProductReaderInterface
{
    public function __construct(
        private readonly string $path,
    ) {}

    public function read(): iterable
    {
        $csv = Reader::createFromPath($this->path);

        $inputBom = Bom::tryFrom($csv->getInputBOM());
        if ($inputBom instanceof Bom && ! $inputBom->isUtf8()) {
            CharsetConverter::addTo($csv, $inputBom->encoding(), Bom::Utf8->encoding());
        }

        foreach ($csv->slice(1) as $record) {
            try {
                yield new ProductParsingResult(
                    row: new ProductRow(
                        code: $this->sanitizeField($record[0]),
                        name: $this->sanitizeField($record[1]),
                        description: $this->sanitizeField($record[2]),
                        stock: $this->sanitizeField($record[3]),
                        price: $this->sanitizeField($record[4]),
                        discontinued_at: ($this->sanitizeField($record[5]) == 'yes') ? now() : null,
                    ),
                    raw: implode(', ', $record),
                );
            } catch (\Throwable $exception) {
                yield new ProductParsingResult(
                    error: $exception->getMessage(),
                    raw: implode(', ', $record),
                );
            }
        }
    }

    private function sanitizeField(?string $value): ?string
    {
        if ($value === null) {
            return $value;
        }

        return trim($value);
    }
}
