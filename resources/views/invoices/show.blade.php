@extends('layouts.app')
@section('title','Invoice Details')
@section('page-title','Invoice Details')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">
        <span class="card-title">{{ $invoice->invoice_number }}</span>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('invoices.pdf',$invoice) }}" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-file-pdf"></i> PDF</a>
            @if($invoice->payment && $invoice->payment->status !== 'paid')
            <a href="{{ route('payments.edit',$invoice->payment) }}" class="btn btn-sm btn-success"><i class="fas fa-credit-card"></i> Record Payment</a>
            @endif
            <a href="{{ route('invoices.edit',$invoice) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
            <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div class="detail-row"><span class="detail-label">Invoice Number</span><span class="detail-value" style="font-weight:700;">{{ $invoice->invoice_number }}</span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value"><a href="{{ route('customers.show',$invoice->customer) }}" style="color:#1d4ed8;">{{ $invoice->customer->customer_name ?? '-' }}</a></span></div>
                <div class="detail-row"><span class="detail-label">Job Type</span><span class="detail-value">{{ ucwords(str_replace('_',' ',$invoice->job_type)) }}</span></div>
                <div class="detail-row"><span class="detail-label">Invoice Date</span><span class="detail-value">{{ $invoice->invoice_date->format('d M Y') }}</span></div>
                <div class="detail-row"><span class="detail-label">Due Date</span><span class="detail-value">{{ $invoice->due_date?->format('d M Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></span></div>
            </div>
            <div>
                <div class="detail-row"><span class="detail-label">Subtotal</span><span class="detail-value">${{ number_format($invoice->subtotal,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Tax</span><span class="detail-value">${{ number_format($invoice->tax,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Discount</span><span class="detail-value">${{ number_format($invoice->discount,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Total Amount</span><span class="detail-value" style="font-size:18px;font-weight:700;color:#0f172a;">${{ number_format($invoice->total_amount,2) }}</span></div>
                @if($invoice->payment)
                <div class="detail-row"><span class="detail-label">Received</span><span class="detail-value" style="color:#16a34a;font-weight:600;">${{ number_format($invoice->payment->received_amount,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Balance</span><span class="detail-value" style="color:#dc2626;font-weight:600;">${{ number_format($invoice->payment->remaining_balance,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Payment Status</span><span class="detail-value"><span class="badge badge-{{ $invoice->payment->status }}">{{ ucfirst(str_replace('_',' ',$invoice->payment->status)) }}</span></span></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection