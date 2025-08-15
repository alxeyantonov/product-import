<?php

namespace Tests\Unit\Import\Services;

use App\Services\Import\Dtos\ProductParsingResult;
use App\Services\Import\Dtos\ProductRow;
use App\Services\Import\Readers\ProductReaderInterface;
use App\Services\Import\Rules\ImportRule;
use App\Services\Import\Services\ProductImportService;
use App\Services\Repositories\Product\ProductRepositoryInterface;
use Tests\TestCase;

class ProductImportServiceTest extends TestCase
{
    public function test_import_success_and_skipped_rows(): void
    {
        $row1 = new ProductRow('code1', 'Product 1', 'desc', 10, 100, now());
        $row2 = new ProductRow('code2', 'Product 2', 'desc', 5, 4);

        $readerMock = $this->createMock(ProductReaderInterface::class);
        $readerMock->method('read')
            ->willReturn([
                new ProductParsingResult(row: $row1, raw: 'any string'),
                new ProductParsingResult(error: 'Some error', raw: 'any string'),
                new ProductParsingResult(row: $row2, raw: 'any string'),
            ]);

        $ruleMock = $this->createMock(ImportRule::class);
        $ruleMock->method('isProductValid')
            ->willReturn(true, false);

        $repoMock = $this->createMock(ProductRepositoryInterface::class);
        $repoMock->method('save')
            ->willReturn(true);

        $service = new ProductImportService(
            productReader: $readerMock,
            productRepository: $repoMock,
            rules: [$ruleMock]
        );

        $result = $service->import();

        $this->assertEquals(3, $result->processed);
        $this->assertEquals(1, $result->success);
        $this->assertCount(1, $result->skipped);
        $this->assertCount(1, $result->errors);
    }
}
