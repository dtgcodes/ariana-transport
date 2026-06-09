<?php

namespace App\Exports;

use App\Models\ImportContainerJob;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ImportJobsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected $status; protected $dateFrom; protected $dateTo;

    public function __construct($status=null, $dateFrom=null, $dateTo=null)
    { $this->status=$status; $this->dateFrom=$dateFrom; $this->dateTo=$dateTo; }

    public function query() {
        $q = ImportContainerJob::with('customer','driver');
        if($this->status) $q->where('status',$this->status);
        if($this->dateFrom) $q->whereDate('created_at','>=',$this->dateFrom);
        if($this->dateTo) $q->whereDate('created_at','<=',$this->dateTo);
        return $q->latest();
    }

    public function title(): string { return 'Import Jobs'; }

    public function headings(): array {
        return ['Job #','BL #','Customer','Container #','Vessel','Arrival','Delivery','Empty Return','Driver','Charges (AED)','Status'];
    }

    public function map($row): array {
        return [$row->job_number, $row->bl_number??'', $row->customer->customer_name??'',
            $row->container_number??'', $row->vessel_name??'',
            $row->arrival_date?->format('d M Y')??'', $row->delivery_date?->format('d M Y')??'',
            $row->empty_return_date?->format('d M Y')??'', $row->driver->driver_name??'',
            number_format($row->charges,2), ucfirst(str_replace('_',' ',$row->status))];
    }

    public function styles(Worksheet $sheet) {
        return [1 => ['font' => ['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'1D4ED8']]]];
    }
}
