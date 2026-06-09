<?php

namespace App\Imports;

use App\Models\Customer;
use App\Models\ExportContainerJob;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ExportJobsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['customer_name']) && empty($row['customer_code'])) return null;

        $customer = Customer::where('customer_name', $row['customer_name'] ?? '')
            ->orWhere('customer_code', $row['customer_code'] ?? '')
            ->first();

        if (!$customer) return null;

        return new ExportContainerJob([
            'job_number'        => $row['job_number'] ?? ExportContainerJob::generateJobNumber(),
            'booking_number'    => $row['booking_number'] ?? null,
            'customer_id'       => $customer->id,
            'container_number'  => $row['container_number'] ?? null,
            'seal_number'       => $row['seal_number'] ?? null,
            'container_size'    => $row['container_size'] ?? null,
            'pickup_location'   => $row['pickup_location'] ?? null,
            'delivery_location' => $row['delivery_location'] ?? null,
            'port'              => $row['port'] ?? null,
            'charges'           => floatval($row['charges'] ?? 0),
            'status'            => in_array(strtolower($row['status'] ?? ''), ['pending','assigned','in_transit','delivered','closed'])
                                   ? strtolower($row['status']) : 'pending',
            'notes'             => $row['notes'] ?? null,
        ]);
    }
}
