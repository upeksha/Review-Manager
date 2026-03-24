<?php

namespace App\Support\Customers;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Models\Business;
use App\Models\Customer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerImportService
{
    public function __construct(
        protected CustomerLimitService $limits,
        protected LogActivityAction $log,
    ) {
    }

    public function import(Business $business, UploadedFile $file): CustomerImportSummary
    {
        $handle = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return new CustomerImportSummary(0, 0, 0, ['Could not read the CSV file.'], true);
        }

        $headers = fgetcsv($handle) ?: [];
        $headers = array_map(fn ($header) => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $header)), $headers);

        if ($headers === [] || array_diff($headers, config('customers.import.allowed_headers'))) {
            fclose($handle);

            return new CustomerImportSummary(0, 0, 0, ['Use the supported header format for customer imports.'], true);
        }

        if (! in_array('email', $headers, true) && ! in_array('phone', $headers, true)) {
            fclose($handle);

            return new CustomerImportSummary(0, 0, 0, ['CSV must include at least an email or phone column.'], true);
        }

        $processed = 0;
        $importable = [];
        $errors = [];
        $seenEmails = [];
        $seenPhones = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rowData = array_pad($row, count($headers), null);
            $mapped = array_combine($headers, $rowData) ?: [];
            $mapped = array_map(fn ($value) => is_string($value) ? trim($value) : $value, $mapped);

            if (collect($mapped)->filter(fn ($value) => $value !== null && $value !== '')->isEmpty()) {
                continue;
            }

            $processed++;

            $email = CustomerNormalizer::email($mapped['email'] ?? null);
            $phone = CustomerNormalizer::phone($mapped['phone'] ?? null);

            $validator = Validator::make([
                'first_name' => $mapped['first_name'] ?? null,
                'last_name' => $mapped['last_name'] ?? null,
                'email' => $email,
                'phone' => $phone,
                'last_visit_at' => $mapped['last_visit_at'] ?? null,
            ], [
                'email' => ['nullable', 'email'],
                'last_visit_at' => ['nullable', 'date'],
            ]);

            $validator->after(function ($validator) use ($email, $phone): void {
                if (! $email && ! $phone) {
                    $validator->errors()->add('email', 'At least one of email or phone is required.');
                }
            });

            if ($validator->fails()) {
                $errors[] = "Row {$processed}: ".$validator->errors()->first();
                continue;
            }

            $emailExists = $email && (
                Customer::query()->where('business_id', $business->id)->whereNull('deleted_at')->where('email_normalized', $email)->exists()
                || in_array($email, $seenEmails, true)
            );

            $phoneExists = $phone && (
                Customer::query()->where('business_id', $business->id)->whereNull('deleted_at')->where('phone_normalized', $phone)->exists()
                || in_array($phone, $seenPhones, true)
            );

            if ($emailExists || $phoneExists) {
                $errors[] = "Row {$processed}: duplicate customer skipped.";
                continue;
            }

            $seenEmails[] = $email;
            $seenPhones[] = $phone;

            $importable[] = [
                'business_id' => $business->id,
                'first_name' => ($mapped['first_name'] ?? null) ?: null,
                'last_name' => ($mapped['last_name'] ?? null) ?: null,
                'email' => $email,
                'email_normalized' => $email,
                'phone' => ($mapped['phone'] ?? null) ?: null,
                'phone_normalized' => $phone,
                'tags' => json_encode(CustomerNormalizer::tags($mapped['tags'] ?? null), JSON_THROW_ON_ERROR),
                'notes' => ($mapped['notes'] ?? null) ?: null,
                'last_visit_at' => ! empty($mapped['last_visit_at']) ? CustomerNormalizer::date($mapped['last_visit_at']) : null,
                'opted_out_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        fclose($handle);

        if (count($importable) > $this->limits->available($business)) {
            $errors[] = "Import rejected: {$business->planDefinition()->name} plan limit would be exceeded.";

            return new CustomerImportSummary($processed, 0, $processed, $errors, true);
        }

        DB::transaction(function () use ($importable): void {
            Customer::query()->insert($importable);
        });

        $this->log->handle(
            $business,
            'customers.imported',
            'Completed a customer CSV import.',
            null,
            $business->user_id,
            [
                'processed' => $processed,
                'imported' => count($importable),
                'skipped' => $processed - count($importable),
            ],
        );

        return new CustomerImportSummary(
            $processed,
            count($importable),
            $processed - count($importable),
            $errors,
            false,
        );
    }
}
