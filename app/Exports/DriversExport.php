<?php

namespace App\Exports;

use App\Models\Driver;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DriversExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    public function query() { return Driver::query()->latest(); }
    public function title(): string { return 'Drivers'; }
    public function headings(): array {
        return ['Driver Name','Mobile','License #','License Expiry','Emirates ID','Status'];
    }
    public function map($row): array {
        return [$row->driver_name, $row->mobile??'', $row->license_number??'',
            $row->license_expiry?->format('d M Y')??'', $row->emirates_id??'', ucfirst($row->status)];
    }
    public function styles(Worksheet $sheet) {
        return [1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'1D4ED8']]]];
    }
}
