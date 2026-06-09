<?php

namespace App\Exports;

use App\Models\FleetVehicle;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FleetVehiclesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    public function query() { return FleetVehicle::query()->latest(); }
    public function title(): string { return 'Fleet Vehicles'; }
    public function headings(): array {
        return ['Vehicle #','Plate #','Make','Model','Year','Insurance Expiry','Registration Expiry','Status'];
    }
    public function map($row): array {
        return [$row->vehicle_number, $row->plate_number, $row->make??'', $row->model??'',
            $row->year??'', $row->insurance_expiry?->format('d M Y')??'',
            $row->registration_expiry?->format('d M Y')??'', ucfirst($row->status)];
    }
    public function styles(Worksheet $sheet) {
        return [1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'1D4ED8']]]];
    }
}
