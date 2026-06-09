<?php

namespace App\Imports;

use App\Models\AutoRecoveryJob;
use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class RecoveryJobsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['customer_name']) && empty($row['customer_code'])) return null;
        $customer = Customer::where('customer_name', $row['customer_name'] ?? '')
            ->orWhere('customer_code', $row['customer_code'] ?? '')->first();
        if (!$customer) return null;

        return new AutoRecoveryJob([
            'recovery_number'   => $row['recovery_number'] ?? AutoRecoveryJob::generateRecoveryNumber(),
            'customer_id'       => $customer->id,
            'vehicle_make'      => $row['vehicle_make'] ?? null,
            'vehicle_model'     => $row['vehicle_model'] ?? null,
            'vehicle_year'      => $row['vehicle_year'] ?? null,
            'plate_number'      => $row['plate_number'] ?? null,
            'recovery_location' => $row['recovery_location'] ?? null,
            'destination'       => $row['destination'] ?? null,
            'charges'           => floatval($row['charges'] ?? 0),
            'status'            => 'open',
            'notes'             => $row['notes'] ?? null,
        ]);
    }
}
