<?php

namespace App\Exports;

use App\Models\VehicleTransportJob;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class VehicleTransportExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected $status; protected $dateFrom; protected $dateTo;
    public function __construct($status=null,$dateFrom=null,$dateTo=null)
    { $this->status=$status; $this->dateFrom=$dateFrom; $this->dateTo=$dateTo; }

    public function query() {
        $q = VehicleTransportJob::with('customer','driver');
        if($this->status) $q->where('status',$this->status);
        if($this->dateFrom) $q->whereDate('created_at','>=',$this->dateFrom);
        if($this->dateTo) $q->whereDate('created_at','<=',$this->dateTo);
        return $q->latest();
    }

    public function title(): string { return 'Vehicle Transport'; }

    public function headings(): array {
        return ['Job #','Customer','Make','Model','Year','VIN','Reg #','Pickup','Delivery','Driver','Charges (AED)','Status'];
    }

    public function map($row): array {
        return [$row->job_number, $row->customer->customer_name??'',
            $row->vehicle_make??'', $row->vehicle_model??'', $row->vehicle_year??'',
            $row->vin??'', $row->registration_number??'',
            $row->pickup_location??'', $row->delivery_location??'',
            $row->driver->driver_name??'', number_format($row->charges,2),
            ucfirst(str_replace('_',' ',$row->status))];
    }

    public function styles(Worksheet $sheet) {
        return [1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'1D4ED8']]]];
    }
}
