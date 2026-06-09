<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PaymentsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected $status; protected $customerId;
    public function __construct($status=null,$customerId=null)
    { $this->status=$status; $this->customerId=$customerId; }

    public function query() {
        $q = Payment::with('customer','invoice');
        if($this->status) $q->where('status',$this->status);
        if($this->customerId) $q->where('customer_id',$this->customerId);
        return $q->latest();
    }

    public function title(): string { return 'Payments'; }

    public function headings(): array {
        return ['Invoice #','Customer','Total (AED)','Received (AED)','Balance (AED)','Payment Date','Method','Status'];
    }

    public function map($row): array {
        return [$row->invoice->invoice_number??'', $row->customer->customer_name??'',
            number_format($row->total_amount,2), number_format($row->received_amount,2),
            number_format($row->remaining_balance,2),
            $row->payment_date?->format('d M Y')??'',
            ucfirst(str_replace('_',' ',$row->payment_method??'')),
            ucfirst(str_replace('_',' ',$row->status))];
    }

    public function styles(Worksheet $sheet) {
        return [1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'16A34A']]]];
    }
}
