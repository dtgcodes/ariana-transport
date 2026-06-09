@extends('layouts.app')
@section('title','Receipt')
@section('page-title','Receipt')
@section('content')
<div class="card" style="max-width:700px;">
    <div class="card-header"><span class="card-title">{{ $receipt->receipt_number }}</span><div style="display:flex;gap:8px;"><a href="{{ route('receipts.pdf',$receipt) }}" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-file-pdf"></i> Download PDF</a><a href="{{ route('receipts.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        <div style="text-align:center;margin-bottom:24px;"><div style="font-size:22px;font-weight:700;color:#0f172a;">PAYMENT RECEIPT</div><div style="color:#64748b;margin-top:4px;">Ariana Towing and Transport, INC</div></div>
        <div class="detail-row"><span class="detail-label">Receipt Number</span><span class="detail-value" style="font-weight:700;">{{ $receipt->receipt_number }}</span></div>
        <div class="detail-row"><span class="detail-label">Invoice</span><span class="detail-value">{{ $receipt->payment->invoice->invoice_number ?? '-' }}</span></div>
        <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value">{{ $receipt->customer->customer_name ?? '-' }}</span></div>
        <div class="detail-row"><span class="detail-label">Amount Received</span><span class="detail-value" style="font-size:20px;font-weight:700;color:#16a34a;">${{ number_format($receipt->amount,2) }}</span></div>
        <div class="detail-row"><span class="detail-label">Date</span><span class="detail-value">{{ $receipt->receipt_date->format('d M Y') }}</span></div>
        <div class="detail-row"><span class="detail-label">Payment Method</span><span class="detail-value">{{ $receipt->payment_method ? ucfirst(str_replace('_',' ',$receipt->payment_method)) : '-' }}</span></div>
        <div class="detail-row"><span class="detail-label">Reference</span><span class="detail-value">{{ $receipt->reference_number ?? '-' }}</span></div>
        <div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $receipt->notes ?? '-' }}</span></div>
    </div>
</div>
@endsection