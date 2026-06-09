<?php

namespace App\Imports;

use App\Models\FleetVehicle;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class FleetVehiclesImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        if (empty($row['vehicle_number'])) return null;
        return new FleetVehicle([
            'vehicle_number'      => $row['vehicle_number'],
            'plate_number'        => $row['plate_number'] ?? $row['vehicle_number'],
            'make'                => $row['make'] ?? null,
            'model'               => $row['model'] ?? null,
            'year'                => $row['year'] ?? null,
            'insurance_expiry'    => !empty($row['insurance_expiry'])
                                     ? $this->parseDate($row['insurance_expiry']) : null,
            'registration_expiry' => !empty($row['registration_expiry'])
                                     ? $this->parseDate($row['registration_expiry']) : null,
            'status'              => in_array(strtolower($row['status'] ?? ''), ['active','inactive','maintenance'])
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
