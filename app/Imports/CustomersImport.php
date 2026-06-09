<?php

namespace App\Imports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;

class CustomersImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['customer_name'])) return null;

        return new Customer([
            'customer_code' => $row['customer_code'] ?? Customer::generateCode(),
            'customer_name' => $row['customer_name'],
            'company_name'  => $row['company_name'] ?? null,
            'mobile'        => $row['mobile'] ?? null,
            'email'         => $row['email'] ?? null,
            'address'       => $row['address'] ?? null,
            'notes'         => $row['notes'] ?? null,
            'status'        => in_array(strtolower($row['status'] ?? ''), ['active','inactive'])
                                ? strtolower($row['status']) : 'active',
        ]);
    }
}
