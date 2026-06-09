<?php

namespace App\Imports;

use App\Models\Driver;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DriversImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['driver_name'])) return null;
        return new Driver([
            'driver_name'    => $row['driver_name'],
            'mobile'         => $row['mobile'] ?? null,
            'address'        => $row['address'] ?? null,
            'license_number' => $row['license_number'] ?? null,
            'license_expiry' => !empty($row['license_expiry'])
                                ? $this->parseDate($row['license_expiry']) : null,
            'emirates_id'    => $row['emirates_id'] ?? null,
            'status'         => in_array(strtolower($row['status'] ?? ''), ['active','inactive'])
                                ? strtolower($row['status']) : 'active',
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
