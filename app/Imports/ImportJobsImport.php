<?php

namespace App\Imports;

use App\Models\Customer;
use App\Models\ImportContainerJob;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportJobsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['customer_name']) && empty($row['customer_code'])) return null;
        $customer = Customer::where('customer_name', $row['customer_name'] ?? '')
            ->orWhere('customer_code', $row['customer_code'] ?? '')->first();
        if (!$customer) return null;

        return new ImportContainerJob([
            'job_number'        => $row['job_number'] ?? ImportContainerJob::generateJobNumber(),
            'bl_number'         => $row['bl_number'] ?? null,
            'customer_id'       => $customer->id,
            'container_number'  => $row['container_number'] ?? null,
            'vessel_name'       => $row['vessel_name'] ?? null,
            'arrival_date'      => !empty($row['arrival_date']) ? $this->parseDate($row['arrival_date']) : null,
            'delivery_date'     => !empty($row['delivery_date']) ? $this->parseDate($row['delivery_date']) : null,
            'empty_return_date' => !empty($row['empty_return_date']) ? $this->parseDate($row['empty_return_date']) : null,
            'charges'           => floatval($row['charges'] ?? 0),
            'status'            => 'pending',
            'notes'             => $row['notes'] ?? null,
        ]);
    }

    private function parseDate($value): ?string
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        try { return \Carbon\Carbon::parse($value)->format('Y-m-d'); } catch (\Exception $e) { return null; }
    }
}
