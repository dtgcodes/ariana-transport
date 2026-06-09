<?php

namespace App\Exports;

use App\Models\ExportContainerJob;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportJobsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected $status;
    protected $customerId;
    protected $dateFrom;
    protected $dateTo;

    public function __construct($status = null, $customerId = null, $dateFrom = null, $dateTo = null)
    {
        $this->status = $status;
        $this->customerId = $customerId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function query()
    {
        $q = ExportContainerJob::with('customer', 'driver', 'vehicle');
        if ($this->status) $q->where('status', $this->status);
        if ($this->customerId) $q->where('customer_id', $this->customerId);
        if ($this->dateFrom) $q->whereDate('created_at', '>=', $this->dateFrom);
        if ($this->dateTo) $q->whereDate('created_at', '<=', $this->dateTo);
        return $q->latest();
    }

    public function title(): string { return 'Export Jobs'; }

    public function headings(): array
    {
        return ['Job #','Booking #','Customer','Container #','Seal #','Size','Pickup','Delivery','Port','Driver','Truck','Charges (AED)','Status','Date'];
    }

    public function map($row): array
    {
        return [
            $row->job_number, $row->booking_number ?? '',
            $row->customer->customer_name ?? '',
            $row->container_number ?? '', $row->seal_number ?? '',
            $row->container_size ?? '', $row->pickup_location ?? '',
            $row->delivery_location ?? '', $row->port ?? '',
            $row->driver->driver_name ?? '',
            $row->vehicle->vehicle_number ?? '',
            number_format($row->charges, 2),
            ucfirst(str_replace('_', ' ', $row->status)),
            $row->created_at->format('d M Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']]]];
    }
}
