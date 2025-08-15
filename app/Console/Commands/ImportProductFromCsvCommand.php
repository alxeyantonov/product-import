<?php

namespace App\Console\Commands;

use App\Services\Import\Readers\CsvProductReader;
use App\Services\Import\Rules\MaximumPriceRule;
use App\Services\Import\Rules\MinimumPriceRule;
use App\Services\Import\Rules\MinimumStockRule;
use App\Services\Import\Services\ProductImportService;
use App\Services\Repositories\Product\FakeProductRepository;
use App\Services\Repositories\Product\MysqlProductRepository;
use Illuminate\Console\Command;

class ImportProductFromCsvCommand extends Command
{
    protected $signature = 'products:csv-import {file : Path to the CSV file to import} {--test : Run in test mode without inserting data}';

    protected $description = 'Import products from a CSV file';

    public function handle()
    {
        $path = $this->argument('file');
        $test = $this->option('test');

        $this->info("Start products from {$path}");
        $this->info('Test mode: '.($test ? 'yes' : 'no'));
        $this->newLine();

        if ($test) {
            $repository = new FakeProductRepository;
        } else {
            $repository = new MysqlProductRepository;
        }

        $service = new ProductImportService(
            productReader: new CsvProductReader($path),
            productRepository: $repository,
            rules: [
                new MinimumPriceRule,
                new MaximumPriceRule,
                new MinimumStockRule,
            ],
        );

        $result = $service->import();

        $this->info('Importing finished!');
        $this->info("Processed: {$result->processed}");
        $this->info("Success: {$result->success}");
        $this->info('Skipped: '.count($result->skipped));
        $this->info('Errors: '.count($result->errors));

        if ($result->skipped) {
            $this->newLine();
            $this->warn('Skipped products:');
            foreach ($result->skipped as $skipped) {
                $this->warn($skipped);
            }
        }

        if ($result->errors) {
            $this->newLine();
            $this->error('Products with errors:');
            foreach ($result->errors as $error) {
                $this->error($error);
            }
        }

    }
}
