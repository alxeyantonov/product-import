<?php

namespace Tests\Unit\Import\Readers;

use App\Services\Import\Readers\CsvProductReader;
use PHPUnit\Framework\TestCase;

class CsvProductReaderTest extends TestCase
{
    public function test_reader_parses_valid_csv(): void
    {
        $file = __DIR__.'/../../../Stubs/Csv/one_valid_product.csv';

        $reader = new CsvProductReader($file);
        $items = iterator_to_array($reader->read());

        $this->assertCount(1, $items);
        $this->assertTrue($items[0]->isValid());

        $this->assertSame('CODE', $items[0]->row->code);
        $this->assertSame('Name', $items[0]->row->name);
        $this->assertSame('Description', $items[0]->row->description);
        $this->assertSame(11, $items[0]->row->stock);
        $this->assertSame(50.12, $items[0]->row->price);
        $this->assertNotNull($items[0]->row->discontinued_at);
    }

    public function test_reader_handles_invalid_row(): void
    {
        $file = __DIR__.'/../../../Stubs/Csv/one_invalid_product.csv';

        $reader = new CsvProductReader($file);
        $items = iterator_to_array($reader->read());

        $this->assertCount(1, $items);
        $this->assertFalse($items[0]->isValid());
        $this->assertNull($items[0]->row);
        $this->assertNotEmpty($items[0]->error);
    }
}
