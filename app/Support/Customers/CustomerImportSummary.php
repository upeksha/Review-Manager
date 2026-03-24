<?php

namespace App\Support\Customers;

readonly class CustomerImportSummary
{
    /**
     * @param  array<int, string>  $errors
     */
    public function __construct(
        public int $rowsProcessed,
        public int $rowsImported,
        public int $rowsSkipped,
        public array $errors,
        public bool $rejected,
    ) {
    }

    public function toArray(): array
    {
        return [
            'rows_processed' => $this->rowsProcessed,
            'rows_imported' => $this->rowsImported,
            'rows_skipped' => $this->rowsSkipped,
            'errors' => $this->errors,
            'rejected' => $this->rejected,
        ];
    }
}
