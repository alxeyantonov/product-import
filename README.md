### Getting Started

Follow these steps to set up and run the project.
```bash
composer install
cp .env.example .env
./vendor/bin/sail up -d
```

Running Tests
```bash
./vendor/bin/sail test
```

To import products from the included stock.csv (provided for convenient testing of the import process) file.
```bash
./vendor/bin/sail artisan products:csv-import /var/www/html/stock.csv
```


### Handling Potential Data Issues

**Handling Potential Data Issues**

The CSV import process has been designed to handle the following potential issues:
1. CSV Formatting
- The importer uses league/csv to parse CSV files, which is robust against common formatting issues such as extra commas or missing fields.
- Each row is wrapped in a ProductParsingResult object that tracks parsing errors. Rows that fail to parse are skipped and reported.

2. Database Compatibility
- Input values are sanitized using trim() and converted to appropriate types in the ProductRow DTO.
- The ProductImportService maps CSV rows to database models using a mapper class, ensuring consistent attribute names and types.
- Products failing to save due to database errors are recorded in the error report.
- **Note**: The original database used latin1 charset. It was converted to utf8mb4 to allow storing additional characters and special symbols.
 
3. Data Encoding and Line Termination
- The importer detects BOM (Byte Order Mark) and non-UTF8 encodings and converts them to UTF-8 using League\Csv\CharsetConverter.
- Line endings (\n, \r\n) are handled transparently by the CSV reader library.

4. Manual File Interference
- Each row is validated against business rules (minimum price, maximum price, minimum stock) before being saved.
- Invalid rows are skipped and reported, preventing corrupted or manually altered data from entering the database.
- Rows that do not meet the import rules are also ignored, as there were no explicit requirements on how they should be handled beyond omission.
- Any additional validation logic can be easily added to the ImportRule classes.

### Notes
- With more development time, additional validations could include:
  - Checking for duplicate product codes in the CSV before saving.
  - Validating numeric fields and dates more strictly.
- Large File Handling

  If the CSV file is very large, the import process could be optimized by inserting data in chunks instead of one row at a time.
  However, this introduces a trade-off — if a single record in the chunk is invalid, the entire chunk will fail to insert.
  This can be mitigated by implementing a fallback mechanism:
  if a chunk insert fails, the process can retry inserting each record individually to identify the problematic record(s) without losing valid rows from the same chunk.
